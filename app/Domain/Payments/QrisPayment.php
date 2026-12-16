<?php

namespace App\Domain\Payments;

class QrisPayment implements PaymentMethodInterface
{
    public function pay(float $amount): array
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Jumlah pembayaran harus lebih dari nol.');
        }

        return [
            'method' => 'qris',
            'amount' => $amount,
            'reference' => 'QR-SIM-' . strtoupper(bin2hex(random_bytes(4))),
            'message' => 'Pembayaran QRIS simulasi menunggu verifikasi admin.',
        ];
    }
}
