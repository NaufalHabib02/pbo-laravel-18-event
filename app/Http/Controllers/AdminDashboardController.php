<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalEvents = Event::count();

        $totalParticipants = User::where('role', 'user')->count();

        $pendingRegistrations = Registration::where('status', 'pending')
            ->count();

        $approvedRegistrations = Registration::where('status', 'paid')
            ->count();

        // Mengambil pendaftaran terbaru
        $latestRegistrations = Registration::with([
            'user',
            'event',
            'ticket',
            'verifier',
        ])
            ->latest('registered_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalParticipants',
            'pendingRegistrations',
            'approvedRegistrations',
            'latestRegistrations'
        ));
    }
}
