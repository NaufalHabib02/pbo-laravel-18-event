<?php

namespace App\Http\Controllers;

use App\Services\CheckInService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use RuntimeException;

class CheckInController extends Controller
{
    public function index()
    {
        return view('admin.check-in');
    }

    public function verify(
        Request $request,
        CheckInService $checkInService
    ) {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100'],
        ]);

        try {
            $checkIn = $checkInService->process(
                $validated['code']
            );

            $checkIn->load([
                'registration.user',
                'registration.event',
                'registration.ticket',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-in berhasil!',
                'data' => [
                    'check_in_code' => $checkIn->check_in_code,
                    'checked_in_at' => $checkIn->checked_in_at
                        ->format('d-m-Y H:i:s'),
                    'participant' => $checkIn->registration->user->name,
                    'event' => $checkIn->registration->event->title,
                    'ticket' => $checkIn->registration->ticket->name,
                    'registration_code' => $checkIn->registration->registration_code,
                ],
            ]);

        } catch (ModelNotFoundException $exception) {

            return response()->json([
                'success' => false,
                'message' => 'Kode tiket tidak ditemukan.',
            ], 404);

        } catch (RuntimeException $exception) {

            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
