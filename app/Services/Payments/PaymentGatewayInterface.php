<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
    /**
     * Create a payment intent or session.
     */
    public function createPayment(array $data): array;
    
    /**
     * Create a subscription.
     */
    public function createSubscription(array $data): array;
    
    /**
     * Cancel a subscription.
     */
    public function cancelSubscription(string $subscriptionId): bool;
    
    /**
     * Process webhook payload.
     */
    public function processWebhook(array $payload, string $signature): array;
    
    /**
     * Refund a payment.
     */
    public function refundPayment(string $paymentId, ?float $amount = null): array;
    
    /**
     * Get payment status.
     */
    public function getPaymentStatus(string $paymentId): string;
    
    /**
     * Get gateway name.
     */
    public function getName(): string;
    
    /**
     * Validate webhook signature.
     */
    public function validateWebhookSignature(string $payload, string $signature): bool;
}