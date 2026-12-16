<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Registration;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use RuntimeException;

class CertificateController extends Controller
{
    /**
     * Admin menerbitkan sertifikat peserta.
     */
    public function issue(
        Registration $registration,
        CertificateService $certificateService
    ) {
        try {
            $certificate = $certificateService
                ->issueForRegistration($registration->id);

            return back()->with(
                'success',
                'Sertifikat berhasil diterbitkan. Kode: ' .
                $certificate->certificate_code
            );

        } catch (RuntimeException $exception) {
            return back()->with(
                'error',
                $exception->getMessage()
            );
        }
    }

    /**
     * Peserta melihat sertifikat miliknya.
     */
    public function show(
        Request $request,
        Certificate $certificate
    ) {
        $certificate->load([
            'registration.user',
            'registration.event',
            'registration.ticket',
        ]);

        abort_unless(
            $certificate->registration->user_id === $request->user()->id,
            403,
            'Anda tidak memiliki akses ke sertifikat ini.'
        );

        return view(
            'user.certificates.show',
            compact('certificate')
        );
    }
}
