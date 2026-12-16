<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil semua pendaftaran milik peserta yang sedang login
        $registrations = $request->user()
            ->registrations()
            ->with(['event.category', 'ticket'])
            ->latest('registered_at')
            ->get();

        // Menghitung jumlah seluruh pendaftaran
        $totalRegistrations = $registrations->count();

        // Menghitung pendaftaran yang masih menunggu
        $pendingRegistrations = $registrations
            ->where('status', 'pending')
            ->count();

        return view('user.dashboard', compact(
            'registrations',
            'totalRegistrations',
            'pendingRegistrations'
        ));
    }
}
