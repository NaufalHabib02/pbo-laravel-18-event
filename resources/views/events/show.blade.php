<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $event->title }} — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111322;
            --dark-soft: #191b30;
            --purple: #a78bfa;
            --purple-light: #c4b5fd;
            --white: #ffffff;
            --muted: #a5a6ba;
            --background: #f7f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: #24263b;
            font-family: 'DM Sans', sans-serif;
        }

        .navbar {
            background: var(--dark);
            padding: 19px 0;
        }

        .brand {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .brand span {
            color: var(--purple);
        }

        .nav-link-custom {
            color: #d5d5e2;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .nav-link-custom:hover {
            color: var(--purple-light);
        }

        .hero {
            background: var(--dark);
            color: white;
            padding: 65px 0 85px;
        }

        .breadcrumb-custom {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .breadcrumb-custom a {
            color: var(--purple-light);
            text-decoration: none;
        }

        .event-category {
            display: inline-block;
            background: rgba(167, 139, 250, .14);
            color: var(--purple-light);
            border: 1px solid rgba(167, 139, 250, .25);
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .event-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(30px, 5vw, 45px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 17px;
        }

        .event-description {
            color: #b9bacb;
            font-size: 15px;
            line-height: 1.8;
            max-width: 760px;
        }

        .main-content {
            margin-top: -35px;
            padding-bottom: 70px;
            position: relative;
        }

        .content-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 12px 35px rgba(20, 20, 50, .04);
        }

        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .information-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #eeeeF4;
        }

        .information-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .information-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1edff;
            color: #8568e9;
            border-radius: 13px;
        }

        .information-icon svg {
            width: 21px;
            height: 21px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .information-label {
            color: #85869a;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .information-value {
            color: #24263b;
            font-size: 14px;
            font-weight: 700;
        }

        .ticket-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 18px;
            padding: 27px;
            position: sticky;
            top: 25px;
            box-shadow: 0 12px 35px rgba(20, 20, 50, .04);
        }

        .ticket-item {
            border: 1px solid #e9e7f2;
            border-radius: 13px;
            padding: 17px;
            margin-bottom: 13px;
            transition: .2s;
        }

        .ticket-item:has(input:checked) {
            border-color: var(--purple);
            background: #faf9ff;
        }

        .ticket-item input {
            accent-color: #8d73eb;
        }

        .ticket-name {
            font-size: 15px;
            font-weight: 800;
        }

        .ticket-price {
            color: #8065e8;
            font-weight: 800;
            font-size: 16px;
        }

        .ticket-description {
            color: #85869a;
            font-size: 12px;
            margin-top: 6px;
        }

        .btn-register {
            display: block;
            width: 100%;
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 11px;
            padding: 14px;
            font-size: 14px;
            font-weight: 800;
            text-align: center;
            text-decoration: none;
            transition: .2s;
        }

        .btn-register:hover {
            background: #8b6fea;
            color: white;
        }

        .btn-login {
            display: block;
            width: 100%;
            background: var(--dark);
            color: white;
            border-radius: 11px;
            padding: 14px;
            text-align: center;
            text-decoration: none;
            font-weight: 700;
        }

        .btn-login:hover {
            background: #282a43;
            color: white;
        }

        .empty-ticket {
            background: #f8f7fc;
            color: #85869a;
            padding: 18px;
            border-radius: 12px;
            font-size: 13px;
        }

        .status-label {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            background: #e2f6e9;
            color: #28734c;
            font-size: 11px;
            font-weight: 800;
        }

        .status-closed {
            background: #fde8eb;
            color: #a43d48;
        }

        .description-text {
            color: #696b80;
            line-height: 1.9;
            font-size: 14px;
            white-space: pre-line;
        }

        footer {
            background: var(--dark);
            color: #a5a6ba;
            padding: 30px 0;
            text-align: center;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 45px 0 70px;
            }

            .content-card,
            .ticket-card {
                padding: 21px;
            }

            .ticket-card {
                position: static;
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

        <div class="d-flex align-items-center gap-4">

            <a href="{{ route('home') }}" class="nav-link-custom">
                Beranda
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="nav-link-custom">
                        Dashboard
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link-custom">
                    Masuk
                </a>
            @endauth

        </div>
    </div>
</nav>


{{-- HERO EVENT --}}
<section class="hero">
    <div class="container">

        <div class="breadcrumb-custom">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="mx-2">/</span>
            Detail Event
        </div>

        <div class="event-category">
            {{ $event->category->name ?? 'Event' }}
        </div>

        <h1 class="event-title">
            {{ $event->title }}
        </h1>

        <p class="event-description mb-4">
            {{ $event->description }}
        </p>

        @if($event->status === 'upcoming')
            <span class="status-label">PENDAFTARAN TERSEDIA</span>
        @else
            <span class="status-label status-closed">
                {{ strtoupper($event->status) }}
            </span>
        @endif

    </div>
</section>


{{-- KONTEN UTAMA --}}
<main class="container main-content">

    <div class="row g-4">

        {{-- INFORMASI EVENT --}}
        <div class="col-lg-7">

            <div class="content-card mb-4">

                <h5 class="section-title">
                    Informasi Event
                </h5>

                {{-- LOKASI --}}
                <div class="information-item">

                    <div class="information-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>

                    <div>
                        <div class="information-label">
                            Lokasi Event
                        </div>

                        <div class="information-value">
                            {{ $event->location }}
                        </div>
                    </div>

                </div>


                {{-- TANGGAL MULAI --}}
                <div class="information-item">

                    <div class="information-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </div>

                    <div>
                        <div class="information-label">
                            Tanggal Mulai
                        </div>

                        <div class="information-value">
                            {{ \Carbon\Carbon::parse($event->start_date)->locale('id')->translatedFormat('d F Y') }}
                        </div>
                    </div>

                </div>


                {{-- WAKTU ACARA --}}
                <div class="information-item">

                    <div class="information-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <div>
                        <div class="information-label">
                            Waktu Acara
                        </div>

                        <div class="information-value">
                            {{ \Carbon\Carbon::parse($event->start_date)->format('H.i') }}
                            –
                            {{ \Carbon\Carbon::parse($event->end_date)->format('H.i') }}
                            WIB
                        </div>
                    </div>

                </div>


                {{-- KATEGORI --}}
                <div class="information-item">

                    <div class="information-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20.5 13.5 13 21l-10-10V3h8l9.5 9.5a.7.7 0 0 1 0 1Z"/>
                            <circle cx="7.5" cy="7.5" r="1"/>
                        </svg>
                    </div>

                    <div>
                        <div class="information-label">
                            Kategori
                        </div>

                        <div class="information-value">
                            {{ $event->category->name ?? 'Umum' }}
                        </div>
                    </div>

                </div>

            </div>


            {{-- DESKRIPSI --}}
            <div class="content-card">

                <h5 class="section-title">
                    Tentang Event
                </h5>

                <div class="description-text">
                    {{ $event->description }}
                </div>

            </div>

        </div>


        {{-- PILIH TIKET --}}
        <div class="col-lg-5">

            <div class="ticket-card">

                <h5 class="section-title mb-2">
                    Pilih Tiket
                </h5>

                <p class="text-secondary small mb-4">
                    Pilih jenis tiket yang ingin lu gunakan untuk mengikuti event ini.
                </p>


                @if($event->status === 'upcoming' && $event->tickets->count() > 0)

                    @auth

                        @if(auth()->user()->role === 'user')

                            <form action="{{ route('registrations.store') }}" method="POST">

                                @csrf

                                @if($errors->any())
                                    <div class="alert alert-danger small">
                                        @foreach($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                @foreach($event->tickets as $ticket)

                                    <label class="ticket-item d-flex gap-3 align-items-start">

                                        <input
                                            type="radio"
                                            name="ticket_id"
                                            value="{{ $ticket->id }}"
                                            class="mt-1"
                                            required
                                            {{ $loop->first ? 'checked' : '' }}
                                            {{ $ticket->sold >= $ticket->quota ? 'disabled' : '' }}
                                        >

                                        <div class="flex-grow-1">

                                            <div class="d-flex justify-content-between gap-2">

                                                <span class="ticket-name">
                                                    {{ $ticket->name }}
                                                </span>

                                                <span class="ticket-price">
                                                    Rp{{ number_format((float) $ticket->price, 0, ',', '.') }}
                                                </span>

                                            </div>

                                            <div class="ticket-description">
                                                {{ $ticket->description ?? 'Tiket resmi event LEXEWU.' }}
                                            </div>

                                            <div class="ticket-description mt-2">
                                                @if($ticket->sold >= $ticket->quota)
                                                    <span class="text-danger fw-bold">
                                                        Tiket Habis
                                                    </span>
                                                @else
                                                    Sisa kuota:
                                                    {{ max(0, $ticket->quota - $ticket->sold) }}
                                                    tiket
                                                @endif
                                            </div>

                                        </div>

                                    </label>

                                @endforeach


                                @if($event->tickets->contains(fn($ticket) => $ticket->sold < $ticket->quota))

                                    <button type="submit" class="btn-register mt-4">
                                        Daftar Sekarang
                                    </button>

                                @else

                                    <div class="empty-ticket text-center">
                                        Maaf, seluruh tiket untuk event ini sudah habis.
                                    </div>

                                @endif

                            </form>

                        @else

                            <div class="empty-ticket mb-3">
                                Akun Admin tidak dapat melakukan pendaftaran sebagai peserta.
                            </div>

                        @endif

                    @else

                        <div class="empty-ticket mb-3">
                            Silakan masuk terlebih dahulu untuk melakukan pendaftaran event.
                        </div>

                        <a href="{{ route('login') }}" class="btn-login">
                            Masuk untuk Mendaftar
                        </a>

                    @endauth

                @else

                    <div class="empty-ticket text-center">
                        Tiket untuk event ini belum tersedia atau pendaftaran sudah ditutup.
                    </div>

                @endif

            </div>

        </div>

    </div>

</main>


{{-- FOOTER --}}
<footer>
    <div class="container">
        © 2026 LEXEWU — One Platform, A Thousand Experiences.
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
