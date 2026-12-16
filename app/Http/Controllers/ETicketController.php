<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;

class ETicketController extends Controller
{
    public function show(Request $request, Registration $registration)
    {
        abort_unless(
            $registration->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke tiket ini.'
        );

        abort_unless(
            $registration->status === 'paid',
            403,
            'E-Ticket hanya tersedia setelah pembayaran berhasil.'
        );

        $registration->load([
            'user',
            'event.category',
            'ticket',
        ]);

        $qrCode = new QrCode(
            data: $registration->registration_code,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10
        );

        $writer = new SvgWriter();

        $result = $writer->write($qrCode);

        $qrCodeSvg = $result->getDataUri();

        return view('user.tickets.show', compact(
            'registration',
            'qrCodeSvg'
        ));
    }
}
