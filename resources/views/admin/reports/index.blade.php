<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Penjualan — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111322;
            --purple: #9280f8;
            --background: #f7f7fb;
            --muted: #777b91;
        }

        body {
            background: var(--background);
            color: #24263b;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            background: var(--dark);
            padding: 17px 0;
        }

        .brand {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .brand span {
            color: #c4b8ff;
        }

        .page-heading {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .muted {
            color: var(--muted);
        }

        .stat-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 27px;
            font-weight: 800;
            margin-top: 10px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #f0edff;
            color: #8065e8;
            font-weight: 800;
        }

        .content-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 17px;
            padding: 24px;
        }

        .section-heading {
            font-family: 'Manrope', sans-serif;
            font-size: 18px;
            font-weight: 800;
        }

        .table {
            vertical-align: middle;
            font-size: 13px;
        }

        .table thead th {
            background: #f8f7fc;
            color: #777b91;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 17px;
            font-weight: 700;
        }

        .btn-purple:hover {
            background: #7966e5;
            color: white;
        }

        .filter-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 16px;
            padding: 22px;
        }

        .report-period {
            background: #f0edff;
            color: #6746bd;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        footer {
            text-align: center;
            padding: 30px 0;
            color: var(--muted);
            font-size: 13px;
        }

        @media print {
            body {
                background: white;
            }

            .navbar,
            .no-print,
            footer {
                display: none !important;
            }

            .content-card,
            .stat-card,
            .filter-card {
                border: 1px solid #ddd;
                box-shadow: none;
                break-inside: avoid;
            }

            main {
                padding-top: 10px !important;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar no-print">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Kembali ke Dashboard
        </a>

    </div>
</nav>


<main class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">

        <p class="text-uppercase muted small fw-bold mb-2">
            LEXEWU / ADMIN / REPORTS
        </p>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h2 class="page-heading mb-2">
                    Laporan Penjualan
                </h2>

                <p class="muted mb-0">
                    Ringkasan transaksi, pendapatan, dan penjualan tiket LEXEWU.
                </p>
            </div>

            <span class="report-period">
                {{ \Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('F') }}
                {{ $selectedYear }}
            </span>

        </div>

    </div>


    {{-- FILTER BULANAN --}}
    <div class="filter-card mb-4 no-print">

        <h5 class="section-heading mb-3">
            Filter Laporan Bulanan
        </h5>

        <form action="{{ route('admin.reports.index') }}"
              method="GET"
              class="row g-3 align-items-end">

            <div class="col-md-5">

                <label for="month" class="form-label fw-semibold">
                    Pilih Bulan
                </label>

                <select name="month" id="month" class="form-select">

                    @foreach(range(1, 12) as $month)

                        <option value="{{ $month }}"
                            {{ $selectedMonth == $month ? 'selected' : '' }}>

                            {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-4">

                <label for="year" class="form-label fw-semibold">
                    Pilih Tahun
                </label>

                <select name="year" id="year" class="form-select">

                    @foreach(range(now()->year - 2, now()->year + 3) as $year)

                        <option value="{{ $year }}"
                            {{ $selectedYear == $year ? 'selected' : '' }}>

                            {{ $year }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-3">

                <button type="submit" class="btn btn-purple w-100">
                    Tampilkan Laporan
                </button>

            </div>

        </form>

    </div>


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-lg col-md-4 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Total Transaksi</span>
                    <div class="stat-icon">T</div>
                </div>

                <div class="stat-number">
                    {{ $totalTransactions }}
                </div>

                <small class="muted">Seluruh pendaftaran</small>

            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Total Pendapatan</span>
                    <div class="stat-icon">Rp</div>
                </div>

                <div class="stat-number" style="font-size:23px;">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </div>

                <small class="muted">Dari transaksi paid</small>

            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Pending</span>
                    <div class="stat-icon">P</div>
                </div>

                <div class="stat-number">
                    {{ $pendingCount }}
                </div>

                <small class="muted">Belum dibayar</small>

            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Paid</span>
                    <div class="stat-icon">✓</div>
                </div>

                <div class="stat-number">
                    {{ $paidCount }}
                </div>

                <small class="muted">Pembayaran diterima</small>

            </div>
        </div>

        <div class="col-lg col-md-4 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Rejected</span>
                    <div class="stat-icon">!</div>
                </div>

                <div class="stat-number">
                    {{ $rejectedCount }}
                </div>

                <small class="muted">Pendaftaran ditolak</small>

            </div>
        </div>

    </div>


    {{-- REKAP EVENT --}}
    <div class="content-card mb-4">

        <div class="mb-3">
            <h5 class="section-heading mb-1">
                Rekap Penjualan Berdasarkan Event
            </h5>

            <p class="muted small mb-0">
                Jumlah pendaftaran dan pendapatan untuk setiap event.
            </p>
        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Event</th>
                        <th>Total Transaksi</th>
                        <th>Transaksi Paid</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($eventReports as $index => $report)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-bold">
                                {{ $report['event']->title ?? 'Event tidak tersedia' }}
                            </td>

                            <td>
                                {{ $report['total_transactions'] }}
                            </td>

                            <td>
                                <strong>
                                    {{ $report['paid_count'] }} Paid
                                </strong>
                            </td>

                            <td class="fw-bold">
                                Rp{{ number_format($report['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4 muted">
                                Belum ada transaksi pada bulan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- REKAP TIKET --}}
    <div class="content-card mb-4">

        <div class="mb-3">
            <h5 class="section-heading mb-1">
                Rekap Penjualan Berdasarkan Jenis Tiket
            </h5>

            <p class="muted small mb-0">
                Perbandingan penjualan berdasarkan jenis tiket.
            </p>
        </div>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Jenis Tiket</th>
                        <th>Event</th>
                        <th>Total Transaksi</th>
                        <th>Tiket Paid</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($ticketReports as $index => $report)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-bold">
                                {{ $report['ticket']->name ?? 'Tiket tidak tersedia' }}
                            </td>

                            <td>
                                {{ $report['event']->title ?? '-' }}
                            </td>

                            <td>
                                {{ $report['total_transactions'] }}
                            </td>

                            <td>
                                <strong>
                                    {{ $report['paid_count'] }} Paid
                                </strong>
                            </td>

                            <td class="fw-bold">
                                Rp{{ number_format($report['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4 muted">
                                Belum ada penjualan tiket pada bulan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- TOMBOL CETAK --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-purple">
            🖨 Cetak Laporan
        </button>

    </div>


    {{-- FOOTER CETAK --}}
    <div class="text-center mt-5 d-none d-print-block">

        <p class="fw-bold mb-1">
            LEXEWU — One Platform, A Thousand Experiences.
        </p>

        <small>
            Laporan {{ \Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('F') }}
            {{ $selectedYear }}
            | Dicetak pada {{ now()->format('d F Y, H:i') }}
        </small>

    </div>

</main>


<footer class="no-print">
    <div class="container">
        LEXEWU — One Platform, A Thousand Experiences.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
