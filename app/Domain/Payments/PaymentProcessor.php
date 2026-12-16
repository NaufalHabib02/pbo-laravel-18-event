<?php

namespace App\Domain\Payments;

final class PaymentProcessor
{
    public static function process(
        PaymentMethodInterface $paymentMethod,
        float $amount
    ): array {
        return $paymentMethod->pay($amount);
    }
}
