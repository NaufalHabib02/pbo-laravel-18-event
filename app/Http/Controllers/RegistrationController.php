<?php

namespace App\Http\Controllers;

use App\Exceptions\RegistrationException;
use App\Services\RegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(
        Request $request,
        RegistrationService $registrationService
    ) {
        $validated = $request->validate([
            'ticket_id' => ['required', 'integer', 'exists:tickets,id'],
        ]);

        try {
            $registration = $registrationService->register(
                $request->user()->id,
                $validated['ticket_id']
            );

            return redirect()->route('payments.show', $registration->id)
                ->with(
                    'success',
                    'Pendaftaran berhasil! Silakan lanjutkan pembayaran.'
                );

        } catch (RegistrationException $exception) {

            return back()->with(
                'error',
                $exception->getMessage()
            );
        }
    }
}
