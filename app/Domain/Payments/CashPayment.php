<?php

namespace App\Domain\Payments;

class CashPayment implements PaymentMethodInterface
{
    public function pay(float $amount): array
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Jumlah pembayaran harus lebih dari nol.');
        }

        return [
            'method' => 'cash',
            'amount' => $amount,
            'reference' => 'CASH-' . strtoupper(bin2hex(random_bytes(4))),
            'message' => 'Pembayaran tunai menunggu konfirmasi admin.',
        ];
    }
}
