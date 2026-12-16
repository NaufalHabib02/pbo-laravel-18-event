<?php

namespace App\Domain\Payments;

interface PaymentMethodInterface
{
    public function pay(float $amount): array;
}
