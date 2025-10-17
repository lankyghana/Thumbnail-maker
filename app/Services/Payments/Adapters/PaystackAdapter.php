<?php

namespace App\Services\Payments\Adapters;

use App\Services\Payments\PaymentGatewayInterface;
use Unicodeveloper\Paystack\Paystack;
use Illuminate\Support\Facades\Log;
use Exception;

class PaystackAdapter implements PaymentGatewayInterface
{
    protected $paystack;
    
    public function __construct()
    {
        $this->paystack = new Paystack();
    }
    
    /**
     * Create a payment intent or session.
     */
    public function createPayment(array $data): array
    {
        try {
            $paymentData = [
                'email' => $data['email'],
                'amount' => $data['amount'] * 100, // Paystack expects amount in kobo/cents
                'currency' => $data['currency'] ?? 'NGN',
                'reference' => $data['reference'] ?? $this->generateReference(),
                'callback_url' => $data['callback_url'] ?? config('app.url') . '/payment/callback',
                'metadata' => [
                    'user_id' => $data['user_id'] ?? null,
                    'plan_id' => $data['plan_id'] ?? null,
                    'type' => $data['type'] ?? 'one_time',
                ]
            ];
            
            $response = $this->paystack->getAuthorizationUrl($paymentData);
            
            return [
                'success' => true,
                'authorization_url' => $response['authorizationUrl'],
                'access_code' => $response['accessCode'],
                'reference' => $response['reference'],
            ];
        } catch (Exception $e) {
            Log::error('Paystack payment creation failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Create a subscription.
     */
    public function createSubscription(array $data): array
    {
        try {
            // First, create a plan if it doesn't exist
            $planCode = $this->createOrGetPlan($data);
            
            $subscriptionData = [
                'customer' => $data['email'],
                'plan' => $planCode,
                'authorization' => $data['authorization_code'] ?? null,
            ];
            
            $response = $this->makeRequest('POST', '/subscription', $subscriptionData);
            
            return [
                'success' => true,
                'subscription_code' => $response['data']['subscription_code'],
                'email_token' => $response['data']['email_token'],
                'status' => $response['data']['status'],
            ];
        } catch (Exception $e) {
            Log::error('Paystack subscription creation failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Cancel a subscription.
     */
    public function cancelSubscription(string $subscriptionId): bool
    {
        try {
            $response = $this->makeRequest('POST', "/subscription/disable", [
                'code' => $subscriptionId,
                'token' => request('token', ''), // Email token for validation
            ]);
            
            return $response['status'] === true;
        } catch (Exception $e) {
            Log::error('Paystack subscription cancellation failed: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Process webhook payload.
     */
    public function processWebhook(array $payload, string $signature): array
    {
        try {
            if (!$this->validateWebhookSignature(json_encode($payload), $signature)) {
                throw new Exception('Invalid webhook signature');
            }
            
            $event = $payload['event'];
            $data = $payload['data'];
            
            switch ($event) {
                case 'charge.success':
                    return $this->handleChargeSuccess($data);
                case 'subscription.create':
                    return $this->handleSubscriptionCreate($data);
                case 'subscription.disable':
                    return $this->handleSubscriptionDisable($data);
                case 'invoice.create':
                    return $this->handleInvoiceCreate($data);
                default:
                    Log::info('Unhandled Paystack webhook event: ' . $event);
                    return ['success' => true, 'message' => 'Event not handled'];
            }
        } catch (Exception $e) {
            Log::error('Paystack webhook processing failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Refund a payment.
     */
    public function refundPayment(string $paymentId, ?float $amount = null): array
    {
        try {
            $refundData = ['transaction' => $paymentId];
            
            if ($amount !== null) {
                $refundData['amount'] = $amount * 100; // Convert to kobo/cents
            }
            
            $response = $this->makeRequest('POST', '/refund', $refundData);
            
            return [
                'success' => true,
                'refund_id' => $response['data']['id'],
                'status' => $response['data']['status'],
                'amount' => $response['data']['amount'] / 100, // Convert back to main currency unit
            ];
        } catch (Exception $e) {
            Log::error('Paystack refund failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Get payment status.
     */
    public function getPaymentStatus(string $paymentId): string
    {
        try {
            $response = $this->makeRequest('GET', "/transaction/verify/{$paymentId}");
            
            if ($response['data']['status'] === 'success') {
                return 'completed';
            } elseif ($response['data']['status'] === 'failed') {
                return 'failed';
            } else {
                return 'pending';
            }
        } catch (Exception $e) {
            Log::error('Paystack payment status check failed: ' . $e->getMessage());
            return 'unknown';
        }
    }
    
    /**
     * Get gateway name.
     */
    public function getName(): string
    {
        return 'paystack';
    }
    
    /**
     * Validate webhook signature.
     */
    public function validateWebhookSignature(string $payload, string $signature): bool
    {
        $computedSignature = hash_hmac('sha512', $payload, config('services.paystack.webhook_secret'));
        return hash_equals($computedSignature, $signature);
    }
    
    /**
     * Generate a unique reference for the payment.
     */
    private function generateReference(): string
    {
        return 'TL_' . time() . '_' . uniqid();
    }
    
    /**
     * Create or get an existing plan.
     */
    private function createOrGetPlan(array $data): string
    {
        $planCode = 'plan_' . strtolower(str_replace(' ', '_', $data['plan_name']));
        
        try {
            // Try to fetch existing plan
            $this->makeRequest('GET', "/plan/{$planCode}");
            return $planCode;
        } catch (Exception $e) {
            // Plan doesn't exist, create it
            $planData = [
                'name' => $data['plan_name'],
                'amount' => $data['amount'] * 100, // Convert to kobo/cents
                'interval' => $data['interval'] ?? 'monthly',
                'plan_code' => $planCode,
                'currency' => $data['currency'] ?? 'NGN',
            ];
            
            $response = $this->makeRequest('POST', '/plan', $planData);
            return $response['data']['plan_code'];
        }
    }
    
    /**
     * Handle charge success webhook.
     */
    private function handleChargeSuccess(array $data): array
    {
        return [
            'success' => true,
            'type' => 'payment_completed',
            'payment_id' => $data['id'],
            'reference' => $data['reference'],
            'amount' => $data['amount'] / 100,
            'currency' => $data['currency'],
            'customer_email' => $data['customer']['email'],
            'metadata' => $data['metadata'] ?? [],
        ];
    }
    
    /**
     * Handle subscription creation webhook.
     */
    private function handleSubscriptionCreate(array $data): array
    {
        return [
            'success' => true,
            'type' => 'subscription_created',
            'subscription_code' => $data['subscription_code'],
            'customer_email' => $data['customer']['email'],
            'plan_code' => $data['plan']['plan_code'],
            'status' => $data['status'],
        ];
    }
    
    /**
     * Handle subscription disable webhook.
     */
    private function handleSubscriptionDisable(array $data): array
    {
        return [
            'success' => true,
            'type' => 'subscription_cancelled',
            'subscription_code' => $data['subscription_code'],
            'customer_email' => $data['customer']['email'],
        ];
    }
    
    /**
     * Handle invoice creation webhook.
     */
    private function handleInvoiceCreate(array $data): array
    {
        return [
            'success' => true,
            'type' => 'invoice_created',
            'subscription_code' => $data['subscription']['subscription_code'],
            'amount' => $data['amount'] / 100,
            'due_date' => $data['due_date'],
        ];
    }
    
    /**
     * Make HTTP request to Paystack API.
     */
    private function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        $url = config('services.paystack.payment_url') . $endpoint;
        $secretKey = config('services.paystack.secret_key');
        
        $headers = [
            'Authorization: Bearer ' . $secretKey,
            'Content-Type: application/json',
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception("HTTP Error: {$httpCode} - {$response}");
        }
        
        $decodedResponse = json_decode($response, true);
        
        if (!$decodedResponse['status']) {
            throw new Exception($decodedResponse['message'] ?? 'Unknown API error');
        }
        
        return $decodedResponse;
    }
}