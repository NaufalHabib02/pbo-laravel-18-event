<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111322;
            --purple: #9280f8;
            --purple-light: #c4b8ff;
            --text: #24263b;
            --muted: #777b91;
            --background: #f7f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--background);
            color: var(--text);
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
            color: var(--purple-light);
        }

        .nav-link-custom {
            color: #d4d4e2;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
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
            padding: 23px;
            height: 100%;
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
            margin-top: 9px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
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
            font-size: 19px;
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
            letter-spacing: .5px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
        }

        .badge-status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
        }

        .status-pending {
            background: #fff3d6;
            color: #9b6b00;
        }

        .status-paid {
            background: #e2f6e9;
            color: #28734c;
        }

        .status-rejected {
            background: #fde8eb;
            color: #a43d48;
        }

        .status-other {
            background: #eeeeF5;
            color: #656579;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-purple:hover {
            background: #7966e5;
            color: white;
        }

        .btn-reject {
            background: #fde8eb;
            color: #a43d48;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-reject:hover {
            background: #f8d4d9;
            color: #8c2732;
        }

        .btn-disabled {
            background: #eeeeF5;
            color: #85869a;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 11px;
            cursor: not-allowed;
        }

        /* Tombol navigasi admin */
        .btn-checkin {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .btn-checkin:hover {
            background: #7966e5;
            color: white;
            transform: translateY(-2px);
        }

        .btn-checkin-icon {
            font-size: 19px;
        }

        /* Tombol sertifikat */
        .btn-certificate {
            display: block;
            width: 100%;
            background: #e9e3ff;
            color: #6746bd;
            border: none;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            text-align: center;
            margin-top: 9px;
        }

        .btn-certificate:hover {
            background: #d8ceff;
            color: #50339d;
        }

        .certificate-issued {
            display: block;
            background: #e2f6e9;
            color: #28734c;
            padding: 8px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            text-align: center;
            margin-top: 9px;
        }

        .certificate-waiting {
            display: block;
            background: #f1eff7;
            color: #777b91;
            padding: 8px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            margin-top: 9px;
        }

        footer {
            padding: 30px 0;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .content-card {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="{{ route('home') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="nav-link-custom">
                Admin: {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">
                    Keluar
                </button>
            </form>
        </div>

    </div>
</nav>


<main class="container py-5">

    {{-- HEADER --}}
    <div class="mb-4">

        <p class="text-uppercase muted small fw-bold mb-2">
            LEXEWU / ADMIN PANEL
        </p>

        <h2 class="page-heading">
            Dashboard Admin
        </h2>

        <p class="muted mb-0">
            Kelola event, kategori, tiket, peserta, pembayaran, dan sertifikat.
        </p>

        {{-- TOMBOL NAVIGASI ADMIN --}}
        <div class="mt-4 d-flex flex-wrap gap-3">

            {{-- KELOLA EVENT --}}
            <a href="{{ route('admin.events.index') }}"
               class="btn-checkin">

                <span class="btn-checkin-icon">✦</span>
                Kelola Event

            </a>

            {{-- KELOLA KATEGORI --}}
            <a href="{{ route('admin.categories.index') }}"
               class="btn-checkin">

                <span class="btn-checkin-icon">▤</span>
                Kelola Kategori

            </a>

            {{-- KELOLA TIKET --}}
            <a href="{{ route('admin.tickets.index') }}"
               class="btn-checkin">

                <span class="btn-checkin-icon">🎟</span>
                Kelola Tiket

            </a>

            {{-- QR CHECK-IN --}}
            <a href="{{ route('admin.checkin.index') }}"
               class="btn-checkin">

                <span class="btn-checkin-icon">▦</span>
                QR Check-in Peserta

            </a>

            {{-- LAPORAN PENJUALAN --}}
            <a href="{{ route('admin.reports.index') }}"
               class="btn-checkin">

                <span class="btn-checkin-icon">📊</span>
                Laporan Penjualan

            </a>

        </div>

    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Total Event</span>
                    <div class="stat-icon">E</div>
                </div>

                <div class="stat-number">{{ $totalEvents }}</div>

            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Total Peserta</span>
                    <div class="stat-icon">P</div>
                </div>

                <div class="stat-number">{{ $totalParticipants }}</div>

            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Menunggu</span>
                    <div class="stat-icon">W</div>
                </div>

                <div class="stat-number">{{ $pendingRegistrations }}</div>

            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">

                <div class="d-flex justify-content-between">
                    <span class="stat-label">Pembayaran Berhasil</span>
                    <div class="stat-icon">✓</div>
                </div>

                <div class="stat-number">{{ $approvedRegistrations }}</div>

            </div>
        </div>

    </div>


    {{-- TABEL PENDAFTARAN --}}
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">

            <div>
                <h5 class="section-heading mb-1">
                    Data Pendaftaran Peserta
                </h5>

                <p class="muted small mb-0">
                    Kelola pembayaran, check-in, dan sertifikat peserta.
                </p>
            </div>

            <span class="badge text-bg-light">
                {{ $latestRegistrations->count() }} Data Terbaru
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Event</th>
                        <th>Tiket</th>
                        <th>Total</th>
                        <th>Kode Registrasi</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Konfirmasi Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($latestRegistrations as $registration)

                        <tr>

                            {{-- PESERTA --}}
                            <td>
                                <strong>
                                    {{ $registration->user->name ?? 'Peserta' }}
                                </strong>
                            </td>

                            {{-- EVENT --}}
                            <td>
                                {{ $registration->event->title ?? '-' }}
                            </td>

                            {{-- TIKET --}}
                            <td>
                                {{ $registration->ticket->name ?? '-' }}
                            </td>

                            {{-- TOTAL --}}
                            <td class="fw-bold">
                                Rp{{ number_format((float) $registration->total_price, 0, ',', '.') }}
                            </td>

                            {{-- KODE --}}
                            <td>
                                <small class="fw-bold">
                                    {{ $registration->registration_code }}
                                </small>
                            </td>

                            {{-- METODE PEMBAYARAN --}}
                            <td>
                                @if($registration->payment_method === 'cash')
                                    Tunai
                                @elseif($registration->payment_method === 'manual')
                                    Transfer Manual
                                @elseif($registration->payment_method === 'qris')
                                    QRIS
                                @else
                                    <span class="muted">
                                        Belum dipilih
                                    </span>
                                @endif
                            </td>

                            {{-- STATUS PEMBAYARAN --}}
                            <td>
                                @if($registration->status === 'pending')
                                    <span class="badge-status status-pending">
                                        PENDING
                                    </span>

                                @elseif($registration->status === 'paid')
                                    <span class="badge-status status-paid">
                                        PAID
                                    </span>

                                @elseif($registration->status === 'rejected')
                                    <span class="badge-status status-rejected">
                                        REJECTED
                                    </span>

                                @else
                                    <span class="badge-status status-other">
                                        {{ strtoupper($registration->status) }}
                                    </span>
                                @endif
                            </td>

                            {{-- ADMIN VERIFIKATOR --}}
                            <td>
                                @if($registration->verifier)
                                    {{ $registration->verifier->name }}
                                @elseif($registration->status === 'paid')
                                    <span class="muted">Sistem</span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>

                            {{-- AKSI ADMIN --}}
                            <td style="min-width: 175px;">

                                @if($registration->status === 'pending')

                                    @if(in_array($registration->payment_method, ['cash', 'manual', 'qris'], true))

                                        <form action="{{ route('admin.payments.confirm', $registration->id) }}"
                                              method="POST"
                                              class="mb-2"
                                              onsubmit="return confirm('Pastikan pembayaran benar-benar sudah diterima. Konfirmasi pembayaran peserta ini?')">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-purple w-100">
                                                Konfirmasi
                                            </button>

                                        </form>

                                    @else

                                        <button type="button"
                                                class="btn-disabled w-100 mb-2"
                                                disabled>
                                            Belum Pilih Metode
                                        </button>

                                    @endif

                                    <form action="{{ route('admin.registrations.reject', $registration->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menolak pendaftaran peserta ini?')">

                                        @csrf

                                        <button type="submit"
                                                class="btn btn-reject w-100">
                                            Tolak
                                        </button>

                                    </form>

                                @elseif($registration->status === 'paid')

                                    <span class="badge-status status-paid">
                                        Sudah Dibayar
                                    </span>

                                    {{-- PEMERIKSAAN CHECK-IN --}}
                                    @if(
                                        $registration->checkIn &&
                                        $registration->checkIn->status === 'present'
                                    )

                                        {{-- PEMERIKSAAN EVENT --}}
                                        @if(
                                            $registration->event &&
                                            \Illuminate\Support\Carbon::parse(
                                                $registration->event->end_date
                                            )->isPast()
                                        )

                                            {{-- CEK SERTIFIKAT YANG SUDAH ADA --}}
                                            @if($registration->certificate)

                                                <span class="certificate-issued">
                                                    ✓ Sertifikat Diterbitkan
                                                </span>

                                            @else

                                                <form action="{{ route('admin.certificates.issue', $registration->id) }}"
                                                      method="POST"
                                                      class="mt-2"
                                                      onsubmit="return confirm('Terbitkan sertifikat untuk peserta ini?')">

                                                    @csrf

                                                    <button type="submit"
                                                            class="btn-certificate">
                                                        Terbitkan Sertifikat
                                                    </button>

                                                </form>

                                            @endif

                                        @else

                                            <span class="certificate-waiting">
                                                Menunggu Event Selesai
                                            </span>

                                        @endif

                                    @else

                                        <span class="certificate-waiting">
                                            Belum Check-in
                                        </span>

                                    @endif

                                @elseif($registration->status === 'rejected')

                                    <span class="badge-status status-rejected">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="muted">
                                        Tidak tersedia
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">

                                <h6 class="fw-bold">
                                    Belum Ada Pendaftaran
                                </h6>

                                <p class="muted small mb-0">
                                    Data pendaftaran peserta akan muncul di sini.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="muted small mt-3 mb-0">
            * Dashboard menampilkan maksimal 10 pendaftaran terbaru.
        </p>

    </div>

</main>


<footer>
    <div class="container">
        © 2026 LEXEWU — One Platform, A Thousand Experiences.
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
