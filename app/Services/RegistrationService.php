<?php

namespace App\Services;

use App\Exceptions\RegistrationException;
use App\Models\Registration;
use App\Models\Ticket;
use App\Domain\Tickets\TicketCodeGenerator;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    // Proses pendaftaran peserta
    public function register(int $userId, int $ticketId): Registration
    {
        return DB::transaction(function () use ($userId, $ticketId) {

            $ticket = Ticket::where('id', $ticketId)
                ->lockForUpdate()
                ->firstOrFail();

            $event = $ticket->event;

            if (!$event || $event->status !== 'upcoming') {
                throw new RegistrationException(
                    'Event ini tidak tersedia untuk pendaftaran.'
                );
            }

            if ($ticket->sold >= $ticket->quota) {
                throw new RegistrationException(
                    'Maaf, kuota tiket sudah habis.'
                );
            }

            $registration = Registration::create([
                'user_id' => $userId,
                'event_id' => $ticket->event_id,
                'ticket_id' => $ticket->id,

                // Menggunakan custom Domain class.
                'registration_code' => TicketCodeGenerator::generate(),

                'status' => 'pending',
                'total_price' => $ticket->price,
                'registered_at' => now(),
            ]);

            $ticket->increment('sold');

            return $registration;
        });
    }

    // Konfirmasi pembayaran peserta
    public function markAsPaid(
        int $registrationId,
        string $paymentMethod,
        ?string $paymentReference = null,
        ?int $verifiedBy = null
    ): Registration {

        if (!in_array($paymentMethod, ['qris', 'manual', 'cash'], true)) {
            throw new RegistrationException(
                'Metode pembayaran tidak valid.'
            );
        }

        return DB::transaction(function () use (
            $registrationId,
            $paymentMethod,
            $paymentReference,
            $verifiedBy
        ) {

            $registration = Registration::where('id', $registrationId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status === 'paid') {
                return $registration;
            }

            if ($registration->status !== 'pending') {
                throw new RegistrationException(
                    'Pendaftaran ini tidak dapat dikonfirmasi pembayarannya.'
                );
            }

            $registration->update([
                'status' => 'paid',
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'paid_at' => now(),
                'verified_by' => $verifiedBy,
            ]);

            return $registration->fresh();
        });
    }

    // Menolak pendaftaran peserta
    public function markAsRejected(int $registrationId): Registration
    {
        return DB::transaction(function () use ($registrationId) {

            $registration = Registration::where('id', $registrationId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'pending') {
                throw new RegistrationException(
                    'Hanya pendaftaran dengan status pending yang dapat ditolak.'
                );
            }

            $registration->update([
                'status' => 'rejected',
            ]);

            return $registration->fresh();
        });
    }
}
