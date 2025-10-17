<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentService;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Models\Subscription;
use App\Models\CreditsWallet;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PaystackController extends Controller
{
    protected PaymentService $paymentService;
    
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    
    /**
     * Initialize a payment session with Paystack.
     */
    public function initializePayment(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'plan_id' => 'required|exists:plans,id',
                'payment_type' => 'required|in:subscription,credits',
            ]);
            
            $user = Auth::user();
            $plan = Plan::findOrFail($validated['plan_id']);
            $gateway = $this->paymentService->getGateway('paystack');
            
            // Prepare payment data
            $paymentData = [
                'email' => $user->email,
                'amount' => $plan->price,
                'currency' => 'NGN', // Default to Naira for Paystack
                'reference' => 'TL_' . time() . '_' . $user->id,
                'callback_url' => config('app.url') . '/api/paystack/callback',
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'type' => $validated['payment_type'],
            ];
            
            $response = $gateway->createPayment($paymentData);
            
            if (!$response['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $response['error'] ?? 'Payment initialization failed',
                ], 400);
            }
            
            // Create payment record
            $payment = Payment::create([
                'user_id' => $user->id,
                'amount' => $plan->price,
                'currency' => 'NGN',
                'gateway' => 'paystack',
                'gateway_payment_id' => $response['reference'],
                'status' => 'pending',
                'type' => $validated['payment_type'],
                'payload' => [
                    'plan_id' => $plan->id,
                    'access_code' => $response['access_code'],
                ],
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'authorization_url' => $response['authorization_url'],
                    'access_code' => $response['access_code'],
                    'reference' => $response['reference'],
                    'payment_id' => $payment->id,
                ],
                'message' => 'Payment initialized successfully',
            ]);
            
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Paystack payment initialization failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed',
            ], 500);
        }
    }
    
    /**
     * Handle Paystack payment callback.
     */
    public function handleCallback(Request $request): JsonResponse
    {
        try {
            $reference = $request->query('reference');
            
            if (!$reference) {
                return response()->json([
                    'success' => false,
                    'message' => 'No payment reference provided',
                ], 400);
            }
            
            $gateway = $this->paymentService->getGateway('paystack');
            $status = $gateway->getPaymentStatus($reference);
            
            // Find the payment record
            $payment = Payment::where('gateway_payment_id', $reference)->first();
            
            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment record not found',
                ], 404);
            }
            
            if ($status === 'completed') {
                DB::transaction(function () use ($payment) {
                    $this->processSuccessfulPayment($payment);
                });
                
                return response()->json([
                    'success' => true,
                    'message' => 'Payment completed successfully',
                    'data' => [
                        'payment_id' => $payment->id,
                        'status' => 'completed',
                    ],
                ]);
            } else {
                $payment->update(['status' => $status]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not completed',
                    'data' => [
                        'payment_id' => $payment->id,
                        'status' => $status,
                    ],
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Paystack callback handling failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Callback processing failed',
            ], 500);
        }
    }
    
    /**
     * Handle Paystack webhooks.
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();
            $signature = $request->header('X-Paystack-Signature');
            
            if (!$signature) {
                return response()->json(['success' => false], 400);
            }
            
            $gateway = $this->paymentService->getGateway('paystack');
            $result = $gateway->processWebhook($payload, $signature);
            
            if (!$result['success']) {
                Log::error('Paystack webhook processing failed: ' . $result['error']);
                return response()->json(['success' => false], 400);
            }
            
            // Process different webhook events
            switch ($result['type']) {
                case 'payment_completed':
                    $this->handlePaymentCompletedWebhook($result);
                    break;
                    
                case 'subscription_created':
                    $this->handleSubscriptionCreatedWebhook($result);
                    break;
                    
                case 'subscription_cancelled':
                    $this->handleSubscriptionCancelledWebhook($result);
                    break;
                    
                default:
                    Log::info('Unhandled Paystack webhook event: ' . $result['type']);
            }
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            Log::error('Paystack webhook failed: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
    
    /**
     * Get payment status.
     */
    public function getPaymentStatus(Request $request, string $reference): JsonResponse
    {
        try {
            $gateway = $this->paymentService->getGateway('paystack');
            $status = $gateway->getPaymentStatus($reference);
            
            $payment = Payment::where('gateway_payment_id', $reference)->first();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'reference' => $reference,
                    'status' => $status,
                    'payment_id' => $payment?->id,
                ],
            ]);
            
        } catch (\Exception $e) {
            Log::error('Paystack status check failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Status check failed',
            ], 500);
        }
    }
    
    /**
     * Process successful payment and update user account.
     */
    protected function processSuccessfulPayment(Payment $payment): void
    {
        $payment->update([
            'status' => 'completed',
            'processed_at' => now(),
        ]);
        
        $planId = $payment->payload['plan_id'] ?? null;
        $plan = Plan::find($planId);
        
        if (!$plan) {
            Log::error("Plan not found for payment ID: {$payment->id}");
            return;
        }
        
        $user = $payment->user;
        
        if ($payment->type === 'subscription') {
            // Create or update subscription
            Subscription::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'plan_id' => $plan->id,
                    'status' => 'active',
                    'gateway' => 'paystack',
                    'gateway_subscription_id' => $payment->gateway_payment_id,
                    'current_period_start' => now(),
                    'current_period_end' => now()->addDays($plan->duration_days ?? 30),
                ]
            );
        } elseif ($payment->type === 'credits') {
            // Add credits to user wallet
            $wallet = CreditsWallet::firstOrCreate(['user_id' => $user->id]);
            $wallet->increment('balance', $plan->credits ?? 0);
        }
        
        Log::info("Payment processed successfully: {$payment->id}");
    }
    
    /**
     * Handle payment completed webhook event.
     */
    protected function handlePaymentCompletedWebhook(array $data): void
    {
        $payment = Payment::where('gateway_payment_id', $data['reference'])->first();
        
        if ($payment && $payment->status !== 'completed') {
            DB::transaction(function () use ($payment) {
                $this->processSuccessfulPayment($payment);
            });
        }
    }
    
    /**
     * Handle subscription created webhook event.
     */
    protected function handleSubscriptionCreatedWebhook(array $data): void
    {
        $user = User::where('email', $data['customer_email'])->first();
        
        if ($user) {
            Log::info("Subscription created for user: {$user->id}");
            // Additional subscription creation logic can be added here
        }
    }
    
    /**
     * Handle subscription cancelled webhook event.
     */
    protected function handleSubscriptionCancelledWebhook(array $data): void
    {
        $subscription = Subscription::where('gateway_subscription_id', $data['subscription_code'])->first();
        
        if ($subscription) {
            $subscription->update(['status' => 'cancelled']);
            Log::info("Subscription cancelled: {$subscription->id}");
        }
    }
}