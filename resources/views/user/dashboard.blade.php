<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - Lexewu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111322;
            --dark-soft: #191b30;
            --purple: #9280f8;
            --purple-light: #c4b8ff;
            --text: #24263b;
            --muted: #777b91;
            --background: #f7f7fb;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
        }

        .navbar {
            background: var(--dark);
            padding: 16px 0;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 2px;
            color: white;
            text-decoration: none;
        }

        .brand span {
            color: var(--purple-light);
        }

        .brand-tagline {
            display: block;
            font-size: 9px;
            letter-spacing: 1.8px;
            color: #aaa9c3;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .welcome-card {
            background: linear-gradient(120deg, #191b30, #34305c);
            border-radius: 18px;
            padding: 30px;
            color: white;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #eeeeF5;
            height: 100%;
        }

        .stat-number {
            font-family: 'Manrope', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: var(--purple);
        }

        .registration-card {
            background: white;
            border: 1px solid #eeeeF5;
            border-radius: 15px;
            padding: 23px;
            height: 100%;
        }

        .registration-code {
            background: #f1efff;
            color: #6553c7;
            padding: 10px 13px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .status-pending {
            background: #fff4d8;
            color: #946200;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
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
            background: #7966e8;
            color: white;
        }

        .empty-state {
            background: white;
            border-radius: 15px;
            padding: 45px 20px;
            text-align: center;
        }

        footer {
            color: var(--muted);
            font-size: 13px;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <a href="{{ route('home') }}" class="brand">
            LEX<span>EWU</span>
            <span class="brand-tagline">EVENT WORLD UPDATE</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white small d-none d-md-inline">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>

<main class="container py-5">

    <section class="welcome-card mb-4">
        <p class="small mb-2" style="color: #c4b8ff; letter-spacing: 2px;">
            MEMBER AREA
        </p>

        <h1 class="page-title mb-2">
            Dashboard Peserta
        </h1>

        <p class="mb-0 text-white-50">
            Selamat datang, {{ Auth::user()->name }}!
            Kelola pendaftaran dan tiket event kamu di sini.
        </p>
    </section>

    <section class="row g-3 mb-5">

        <div class="col-md-6">
            <div class="stat-card">
                <p class="text-secondary mb-2">Total Pendaftaran</p>

                <div class="stat-number">
                    {{ $totalRegistrations }}
                </div>

                <small class="text-secondary">
                    Jumlah event yang kamu daftarkan
                </small>
            </div>
        </div>

        <div class="col-md-6">
            <div class="stat-card">
                <p class="text-secondary mb-2">Menunggu Pembayaran</p>

                <div class="stat-number">
                    {{ $pendingRegistrations }}
                </div>

                <small class="text-secondary">
                    Pendaftaran yang masih berstatus pending
                </small>
            </div>
        </div>

    </section>

    <section>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h2 class="page-title h4 mb-1">
                    Pendaftaran Saya
                </h2>

                <p class="text-secondary small mb-0">
                    Daftar event yang sudah kamu ikuti.
                </p>
            </div>

            <a href="{{ route('events.index') }}" class="btn btn-purple">
                Cari Event
            </a>

        </div>

        @forelse ($registrations as $registration)

            <div class="registration-card mb-3">

                <div class="row align-items-center g-3">

                    <div class="col-lg-8">

                        <div class="mb-2">
                            <span class="small text-secondary">
                                {{ $registration->event->category->name ?? 'Event' }}
                            </span>
                        </div>

                        <h4 class="fw-bold mb-2">
                            {{ $registration->event->title }}
                        </h4>

                        <p class="text-secondary small mb-3">
                            <i class="bi bi-geo-alt"></i>
                            {{ $registration->event->location }}
                        </p>

                        <div class="row g-3">

                            <div class="col-sm-6">
                                <div class="small text-secondary">
                                    Tanggal Event
                                </div>

                                <strong>
                                    {{ \Carbon\Carbon::parse($registration->event->start_date)->format('d F Y') }}
                                </strong>
                            </div>

                            <div class="col-sm-6">
                                <div class="small text-secondary">
                                    Jenis Tiket
                                </div>

                                <strong>
                                    {{ $registration->ticket->name }}
                                </strong>
                            </div>

                            <div class="col-sm-6">
                                <div class="small text-secondary">
                                    Harga Tiket
                                </div>

                                <strong>
                                    Rp{{ number_format($registration->total_price, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="col-sm-6">
                                <div class="small text-secondary">
                                    Tanggal Pendaftaran
                                </div>

                                <strong>
                                    {{ $registration->registered_at->format('d F Y') }}
                                </strong>
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-4 text-lg-end">

                        <div class="mb-3">
                            @if ($registration->status === 'approved')
                                <span class="status-approved">
                                    Berhasil
                                </span>
                            @else
                                <span class="status-pending">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            @endif
                        </div>

                        <div class="small text-secondary mb-2">
                            Kode Registrasi
                        </div>

                        <div class="registration-code mb-3">
                            {{ $registration->registration_code }}
                        </div>

                        <div>
                            <a href="{{ route('tickets.show', $registration->id) }}"
                               class="btn btn-purple btn-sm">
                                Lihat E-Ticket
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <h5 class="fw-bold">Belum Ada Pendaftaran</h5>

                <p class="text-secondary">
                    Kamu belum mendaftarkan diri ke event mana pun.
                </p>

                <a href="{{ route('events.index') }}" class="btn btn-purple">
                    Jelajahi Event
                </a>
            </div>

        @endforelse

    </section>

</main>

<footer class="container text-center py-4">
    © 2026 Lexewu — One Platform, A Thousand Experiences.
</footer>

</body>
</html>
