<?php

namespace App\Http\Controllers;

use App\Domain\Payments\CashPayment;
use App\Domain\Payments\PaymentProcessor;
use App\Domain\Payments\QrisPayment;
use App\Models\Registration;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Request $request, Registration $registration)
    {
        abort_unless(
            $registration->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pembayaran ini.'
        );

        $registration->load([
            'event.category',
            'ticket',
        ]);

        $qrCodeSvg = null;

        if (
            $registration->payment_method === 'qris' &&
            $registration->status === 'pending'
        ) {
            $paymentPayload = implode("\n", [
                'LEXEWU - SIMULASI PEMBAYARAN',
                'Kode: ' . $registration->registration_code,
                'Event: ' . $registration->event->title,
                'Peserta: ' . $request->user()->name,
                'Total: Rp' . number_format(
                    (float) $registration->total_price,
                    0,
                    ',',
                    '.'
                ),
                'Status: MENUNGGU KONFIRMASI ADMIN',
            ]);

            $qrCode = new QrCode(
                data: $paymentPayload,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 280,
                margin: 10
            );

            $writer = new SvgWriter();

            $result = $writer->write($qrCode);

            $qrCodeSvg = $result->getDataUri();
        }

        return view('user.payments.show', compact(
            'registration',
            'qrCodeSvg'
        ));
    }

    // Memilih metode pembayaran QRIS simulasi
    public function selectQris(
        Request $request,
        Registration $registration
    ) {
        abort_unless(
            $registration->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pembayaran ini.'
        );

        if ($registration->status !== 'pending') {
            return back()->with(
                'error',
                'Pendaftaran ini tidak dapat memilih metode pembayaran.'
            );
        }

        $paymentResult = PaymentProcessor::process(
            new QrisPayment(),
            (float) $registration->total_price
        );

        $registration->update([
            'payment_method' => $paymentResult['method'],
            'payment_reference' => $paymentResult['reference'],
        ]);

        return redirect()
            ->route('payments.show', $registration->id)
            ->with(
                'success',
                'QR pembayaran simulasi berhasil dibuat.'
            );
    }

    // Memilih metode pembayaran tunai
    public function selectCash(
        Request $request,
        Registration $registration
    ) {
        abort_unless(
            $registration->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke pembayaran ini.'
        );

        if ($registration->status !== 'pending') {
            return back()->with(
                'error',
                'Pendaftaran ini tidak dapat memilih metode pembayaran.'
            );
        }

        $paymentResult = PaymentProcessor::process(
            new CashPayment(),
            (float) $registration->total_price
        );

        $registration->update([
            'payment_method' => $paymentResult['method'],
            'payment_reference' => $paymentResult['reference'],
        ]);

        return back()->with(
            'success',
            'Metode pembayaran tunai berhasil dipilih. Silakan lakukan pembayaran kepada panitia.'
        );
    }
}
