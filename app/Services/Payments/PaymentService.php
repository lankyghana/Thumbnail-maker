<?php

namespace App\Services\Payments;

use App\Services\Payments\PaymentGatewayInterface;
use App\Services\Payments\Adapters\StripeAdapter;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    private array $gateways = [];

    public function __construct()
    {
        $this->registerGateways();
    }

    /**
     * Register available payment gateways.
     */
    private function registerGateways(): void
    {
        $this->gateways['stripe'] = new StripeAdapter();
        $this->gateways['paystack'] = new \App\Services\Payments\Adapters\PaystackAdapter();
        
        // Add other gateways as needed
        // $this->gateways['paypal'] = new PayPalAdapter();
    }

    /**
     * Get a specific payment gateway.
     */
    public function getGateway(string $name): PaymentGatewayInterface
    {
        if (!isset($this->gateways[$name])) {
            throw new \Exception("Payment gateway '{$name}' not found");
        }

        return $this->gateways[$name];
    }

    /**
     * Get all available gateways.
     */
    public function getAvailableGateways(): array
    {
        return array_keys($this->gateways);
    }

    /**
     * Create a subscription checkout session.
     */
    public function createSubscriptionCheckout(User $user, Plan $plan, string $billingCycle, string $gateway = 'stripe'): array
    {
        $paymentGateway = $this->getGateway($gateway);

        $checkoutData = [
            'user_id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'price_id' => $this->getPlanPriceId($plan, $billingCycle, $gateway),
            'success_url' => url('/dashboard/subscription/success'),
            'cancel_url' => url('/dashboard/subscription/cancel'),
        ];

        $result = $paymentGateway->createSubscription($checkoutData);

        // Log the checkout attempt
        Log::info('Subscription checkout created', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'gateway' => $gateway,
            'session_id' => $result['id'],
        ]);

        return $result;
    }

    /**
     * Purchase credits checkout session.
     */
    public function createCreditsCheckout(User $user, int $credits, float $amount, string $gateway = 'stripe'): array
    {
        $paymentGateway = $this->getGateway($gateway);

        $checkoutData = [
            'user_id' => $user->id,
            'amount' => $amount,
            'currency' => 'usd',
            'product_name' => "{$credits} thumbnail maker Credits",
            'success_url' => url('/dashboard/credits/success'),
            'cancel_url' => url('/dashboard/credits/cancel'),
            'metadata' => [
                'type' => 'credits_purchase',
                'credits' => $credits,
                'user_id' => $user->id,
            ],
        ];

        $result = $paymentGateway->createPayment($checkoutData);

        // Create pending payment record
        Payment::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'currency' => 'usd',
            'gateway' => $gateway,
            'gateway_payment_id' => $result['id'],
            'status' => 'pending',
            'type' => 'credit_purchase',
            'payload' => [
                'credits' => $credits,
                'checkout_session' => $result,
            ],
        ]);

        return $result;
    }

    /**
     * Process webhook from payment gateway.
     */
    public function processWebhook(string $gateway, array $payload, string $signature): array
    {
        $paymentGateway = $this->getGateway($gateway);

        if (!$paymentGateway->validateWebhookSignature(json_encode($payload), $signature)) {
            throw new \Exception('Invalid webhook signature');
        }

        $webhookData = $paymentGateway->processWebhook($payload, $signature);

        // Process the webhook based on event type
        return $this->handleWebhookEvent($gateway, $webhookData);
    }

    /**
     * Handle different webhook events.
     */
    private function handleWebhookEvent(string $gateway, array $webhookData): array
    {
        $eventType = $webhookData['event_type'];
        $data = $webhookData['data'];

        switch ($eventType) {
            case 'checkout.session.completed':
                return $this->handleCheckoutCompleted($gateway, $data);
            
            case 'invoice.payment_succeeded':
                return $this->handleSubscriptionPayment($gateway, $data);
            
            case 'customer.subscription.deleted':
                return $this->handleSubscriptionCancelled($gateway, $data);
            
            case 'payment_intent.succeeded':
                return $this->handlePaymentSucceeded($gateway, $data);
            
            default:
                Log::info("Unhandled webhook event: {$eventType}", $webhookData);
                return ['status' => 'ignored'];
        }
    }

    /**
     * Handle completed checkout sessions.
     */
    private function handleCheckoutCompleted(string $gateway, array $data): array
    {
        $userId = $data['client_reference_id'];
        $user = User::find($userId);

        if (!$user) {
            throw new \Exception('User not found for checkout session');
        }

        if (isset($data['subscription'])) {
            // Handle subscription checkout
            $this->handleSubscriptionCreated($gateway, $data, $user);
        } else {
            // Handle one-time payment (credits)
            $this->handleCreditsPayment($gateway, $data, $user);
        }

        return ['status' => 'processed'];
    }

    /**
     * Get plan price ID for specific gateway and billing cycle.
     */
    private function getPlanPriceId(Plan $plan, string $billingCycle, string $gateway): string
    {
        // This would typically be stored in a separate table mapping plans to gateway price IDs
        // For now, we'll use a simple convention
        $priceMapping = [
            'stripe' => [
                'basic_monthly' => 'price_basic_monthly_stripe',
                'basic_yearly' => 'price_basic_yearly_stripe',
                'pro_monthly' => 'price_pro_monthly_stripe',
                'pro_yearly' => 'price_pro_yearly_stripe',
            ],
        ];

        $key = "{$plan->slug}_{$billingCycle}";
        
        if (!isset($priceMapping[$gateway][$key])) {
            throw new \Exception("Price ID not found for plan {$plan->slug} on {$gateway}");
        }

        return $priceMapping[$gateway][$key];
    }

    // Additional helper methods would be implemented here...
    private function handleSubscriptionCreated(string $gateway, array $data, User $user): void
    {
        // Implementation for handling new subscriptions
    }

    private function handleCreditsPayment(string $gateway, array $data, User $user): void
    {
        // Implementation for handling credit purchases
    }

    private function handleSubscriptionPayment(string $gateway, array $data): array
    {
        // Implementation for recurring subscription payments
        return ['status' => 'processed'];
    }

    private function handleSubscriptionCancelled(string $gateway, array $data): array
    {
        // Implementation for cancelled subscriptions
        return ['status' => 'processed'];
    }

    private function handlePaymentSucceeded(string $gateway, array $data): array
    {
        // Implementation for successful payments
        return ['status' => 'processed'];
    }
}