<?php

namespace App\Http\Controllers;

use App\Exceptions\RegistrationException;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class PaymentVerificationController extends Controller
{
    // ==========================================
    // KONFIRMASI PEMBAYARAN PESERTA
    // ==========================================

    public function confirm(
        Request $request,
        Registration $registration,
        RegistrationService $registrationService
    ) {
        try {

            // Pastikan peserta sudah memilih metode pembayaran
            if (!in_array(
                $registration->payment_method,
                ['cash', 'manual', 'qris'],
                true
            )) {
                throw new RegistrationException(
                    'Peserta belum memilih metode pembayaran.'
                );
            }

            // Ambil metode pembayaran yang dipilih peserta
            $paymentMethod = $registration->payment_method;

            // Membuat referensi pembayaran
            $paymentReference = strtoupper($paymentMethod)
                . '-' . $registration->registration_code;

            // Proses konfirmasi pembayaran
            $registrationService->markAsPaid(
                $registration->id,
                $paymentMethod,
                $paymentReference,
                $request->user()->id
            );

            return back()->with(
                'success',
                'Pembayaran peserta berhasil dikonfirmasi.'
            );

        } catch (RegistrationException $exception) {

            return back()->with(
                'error',
                $exception->getMessage()
            );

        }
    }


    // ==========================================
    // MENOLAK PENDAFTARAN PESERTA
    // ==========================================

    public function reject(
        Request $request,
        Registration $registration,
        RegistrationService $registrationService
    ) {
        try {

            // Proses penolakan pendaftaran
            $registrationService->markAsRejected(
                $registration->id
            );

            return back()->with(
                'success',
                'Pendaftaran peserta berhasil ditolak.'
            );

        } catch (RegistrationException $exception) {

            return back()->with(
                'error',
                $exception->getMessage()
            );

        }
    }
}
