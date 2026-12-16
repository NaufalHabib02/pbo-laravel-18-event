<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = (int) $request->input('month', now()->month);
        $selectedYear = (int) $request->input('year', now()->year);

        // Validasi bulan dan tahun.
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = now()->month;
        }

        if ($selectedYear < 2020 || $selectedYear > 2100) {
            $selectedYear = now()->year;
        }

        // Ambil transaksi sesuai bulan dan tahun.
        $registrations = Registration::with(['event', 'ticket'])
            ->whereYear('registered_at', $selectedYear)
            ->whereMonth('registered_at', $selectedMonth)
            ->latest()
            ->get();

        // Ringkasan transaksi.
        $totalTransactions = $registrations->count();

        $pendingCount = $registrations
            ->where('status', 'pending')
            ->count();

        $paidCount = $registrations
            ->where('status', 'paid')
            ->count();

        $rejectedCount = $registrations
            ->where('status', 'rejected')
            ->count();

        // Pendapatan hanya dari transaksi paid.
        $totalRevenue = $registrations
            ->where('status', 'paid')
            ->sum(function ($registration) {
                return (float) $registration->total_price;
            });

        // Rekap berdasarkan event.
        $eventReports = $registrations
            ->groupBy('event_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'event' => $first->event,
                    'total_transactions' => $items->count(),
                    'paid_count' => $items
                        ->where('status', 'paid')
                        ->count(),
                    'revenue' => $items
                        ->where('status', 'paid')
                        ->sum(function ($registration) {
                            return (float) $registration->total_price;
                        }),
                ];
            })
            ->values();

        // Rekap berdasarkan jenis tiket.
        $ticketReports = $registrations
            ->groupBy('ticket_id')
            ->map(function ($items) {
                $first = $items->first();

                return [
                    'ticket' => $first->ticket,
                    'event' => $first->event,
                    'total_transactions' => $items->count(),
                    'paid_count' => $items
                        ->where('status', 'paid')
                        ->count(),
                    'revenue' => $items
                        ->where('status', 'paid')
                        ->sum(function ($registration) {
                            return (float) $registration->total_price;
                        }),
                ];
            })
            ->values();

        return view('admin.reports.index', compact(
            'totalTransactions',
            'totalRevenue',
            'pendingCount',
            'paidCount',
            'rejectedCount',
            'eventReports',
            'ticketReports',
            'selectedMonth',
            'selectedYear'
        ));
    }
}
