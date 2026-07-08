<?php

namespace App\Services\Donation;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment session.
     *
     * @param float $amount
     * @param string $currency
     * @param array $metadata
     * @return array Contains order_id, payment_url, etc.
     */
    public function createOrder(float $amount, string $currency, array $metadata = []): array;

    /**
     * Verify the payment signature or status after callback.
     *
     * @param array $paymentData Data received from gateway callback
     * @return bool
     */
    public function verifyPayment(array $paymentData): bool;
}
