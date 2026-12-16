<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Registration;
use Illuminate\Support\Str;
use RuntimeException;

class CertificateService
{
    public function issueForRegistration(
        int $registrationId
    ): Certificate {
        $registration = Registration::with([
            'user',
            'event',
            'checkIn',
            'certificate',
        ])->findOrFail($registrationId);

        // Peserta harus sudah membayar.
        if ($registration->status !== 'paid') {
            throw new RuntimeException(
                'Sertifikat hanya tersedia untuk peserta yang sudah membayar.'
            );
        }

        // Peserta harus sudah melakukan check-in.
        if (
            !$registration->checkIn ||
            $registration->checkIn->status !== 'present'
        ) {
            throw new RuntimeException(
                'Sertifikat hanya diberikan kepada peserta yang sudah check-in.'
            );
        }

        // Event harus sudah selesai.
        if (
            !$registration->event ||
            now()->lt($registration->event->end_date)
        ) {
            throw new RuntimeException(
                'Sertifikat belum tersedia karena event belum selesai.'
            );
        }

        // Jangan membuat sertifikat ganda.
        if ($registration->certificate) {
            return $registration->certificate;
        }

        return Certificate::create([
            'registration_id' => $registration->id,
            'certificate_code' => 'LEX-CERT-' .
                strtoupper(Str::random(10)),
            'issued_at' => now(),
        ]);
    }
}
