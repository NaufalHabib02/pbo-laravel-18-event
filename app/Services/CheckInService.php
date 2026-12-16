<?php

namespace App\Services;

use App\Models\CheckIn;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckInService
{
    public function process(string $registrationCode): CheckIn
    {
        return DB::transaction(function () use ($registrationCode) {

            $registration = Registration::where(
                'registration_code',
                $registrationCode
            )
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'paid') {
                throw new RuntimeException(
                    'Tiket belum dibayar atau belum dikonfirmasi admin.'
                );
            }

            $existingCheckIn = CheckIn::where(
                'registration_id',
                $registration->id
            )->exists();

            if ($existingCheckIn) {
                throw new RuntimeException(
                    'Tiket ini sudah pernah digunakan untuk check-in.'
                );
            }

            return CheckIn::create([
                'registration_id' => $registration->id,
                'check_in_code' => 'CHK-' . strtoupper(Str::random(10)),
                'checked_in_at' => now(),
                'status' => 'present',
            ]);
        });
    }
}
