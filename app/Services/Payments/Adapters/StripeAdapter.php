<?php

namespace App\Services\Payments\Adapters;

use App\Services\Payments\PaymentGatewayInterface;
use Stripe\StripeClient;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeAdapter implements PaymentGatewayInterface
{
    private StripeClient $stripe;
    private string $webhookSecret;

    public function __construct()
    {
        $stripeKey = config('services.stripe.secret');
        if (empty($stripeKey)) {
            $stripeKey = 'sk_test_dummy_key_for_development'; // Dummy key to prevent errors
        }
        $this->stripe = new StripeClient($stripeKey);
        $this->webhookSecret = config('services.stripe.webhook_secret') ?? '';
    }

    public function createPayment(array $data): array
    {
        $session = $this->stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => $data['currency'] ?? 'usd',
                        'product_data' => [
                            'name' => $data['product_name'],
                        ],
                        'unit_amount' => $data['amount'] * 100, // Convert to cents
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => $data['success_url'],
            'cancel_url' => $data['cancel_url'],
            'client_reference_id' => $data['user_id'],
            'metadata' => $data['metadata'] ?? [],
        ]);

        return [
            'id' => $session->id,
            'url' => $session->url,
            'status' => $session->status,
        ];
    }

    public function createSubscription(array $data): array
    {
        // Create or retrieve customer
        $customer = $this->stripe->customers->create([
            'email' => $data['email'],
            'name' => $data['name'],
            'metadata' => [
                'user_id' => $data['user_id'],
            ],
        ]);

        $session = $this->stripe->checkout->sessions->create([
            'payment_method_types' => ['card'],
            'customer' => $customer->id,
            'line_items' => [
                [
                    'price' => $data['price_id'],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'subscription',
            'success_url' => $data['success_url'],
            'cancel_url' => $data['cancel_url'],
            'client_reference_id' => $data['user_id'],
        ]);

        return [
            'id' => $session->id,
            'url' => $session->url,
            'customer_id' => $customer->id,
            'status' => $session->status,
        ];
    }

    public function cancelSubscription(string $subscriptionId): bool
    {
        try {
            $this->stripe->subscriptions->cancel($subscriptionId);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function processWebhook(array $payload, string $signature): array
    {
        try {
            $event = Webhook::constructEvent(
                json_encode($payload),
                $signature,
                $this->webhookSecret
            );

            return [
                'event_type' => $event->type,
                'data' => $event->data->object,
                'event_id' => $event->id,
            ];
        } catch (SignatureVerificationException $e) {
            throw new \Exception('Invalid webhook signature');
        }
    }

    public function refundPayment(string $paymentId, ?float $amount = null): array
    {
        $refundData = ['payment_intent' => $paymentId];
        
        if ($amount) {
            $refundData['amount'] = $amount * 100; // Convert to cents
        }

        $refund = $this->stripe->refunds->create($refundData);

        return [
            'id' => $refund->id,
            'amount' => $refund->amount / 100,
            'status' => $refund->status,
        ];
    }

    public function getPaymentStatus(string $paymentId): string
    {
        $payment = $this->stripe->paymentIntents->retrieve($paymentId);
        return $payment->status;
    }

    public function getName(): string
    {
        return 'stripe';
    }

    public function validateWebhookSignature(string $payload, string $signature): bool
    {
        try {
            Webhook::constructEvent($payload, $signature, $this->webhookSecret);
            return true;
        } catch (SignatureVerificationException $e) {
            return false;
        }
    }

    /**
     * Create a Stripe product and price for a plan.
     */
    public function createPlanPrice(array $planData): array
    {
        $product = $this->stripe->products->create([
            'name' => $planData['name'],
            'description' => $planData['description'],
            'metadata' => [
                'plan_id' => $planData['plan_id'],
            ],
        ]);

        $monthlyPrice = $this->stripe->prices->create([
            'currency' => 'usd',
            'product' => $product->id,
            'unit_amount' => $planData['price_monthly'] * 100,
            'recurring' => ['interval' => 'month'],
            'metadata' => [
                'plan_id' => $planData['plan_id'],
                'interval' => 'monthly',
            ],
        ]);

        $yearlyPrice = $this->stripe->prices->create([
            'currency' => 'usd',
            'product' => $product->id,
            'unit_amount' => $planData['price_yearly'] * 100,
            'recurring' => ['interval' => 'year'],
            'metadata' => [
                'plan_id' => $planData['plan_id'],
                'interval' => 'yearly',
            ],
        ]);

        return [
            'product_id' => $product->id,
            'monthly_price_id' => $monthlyPrice->id,
            'yearly_price_id' => $yearlyPrice->id,
        ];
    }
}