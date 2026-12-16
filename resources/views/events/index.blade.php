<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEXEWU — Event World Update</title>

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
            --surface: #ffffff;
            --background: #f7f7fb;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--background);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        /* NAVBAR */

        .navbar {
            background: var(--dark);
            padding: 17px 0;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
        }

        .brand-name {
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 20px;
            line-height: 1.15;
        }

        .brand-name span {
            color: var(--purple-light);
        }

        .brand-tagline {
            display: block;
            color: #c0c1d0;
            font-size: 9px;
            letter-spacing: 1.8px;
            margin-top: 4px;
        }

        .brand-since {
            display: block;
            color: #8d8fa6;
            font-size: 8px;
            letter-spacing: 2.5px;
            margin-top: 3px;
        }

        .navbar .nav-link {
            color: #d1d2df;
            font-size: 14px;
            transition: .2s;
        }

        .navbar .nav-link:hover {
            color: var(--purple-light);
        }

        .btn-lexewu {
            background: var(--purple);
            border: 1px solid var(--purple);
            color: #fff;
            border-radius: 50px;
            padding: 11px 23px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-lexewu:hover {
            background: #7967e8;
            border-color: #7967e8;
            color: #fff;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 80% 25%, rgba(146,128,248,.22), transparent 32%),
                linear-gradient(120deg, #111322, #1b1b36 65%, #29234d);
            color: white;
            padding: 100px 0 115px;
        }

        .hero::after {
            content: "LX";
            position: absolute;
            right: 7%;
            bottom: -110px;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 380px;
            line-height: 1;
            color: rgba(255,255,255,.025);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border: 1px solid rgba(196,184,255,.3);
            background: rgba(146,128,248,.09);
            color: var(--purple-light);
            padding: 9px 15px;
            border-radius: 50px;
            font-size: 11px;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .hero-label::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--purple-light);
        }

        .hero h1 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: clamp(38px, 5.5vw, 68px);
            line-height: 1.13;
            letter-spacing: -2px;
            margin: 28px 0 22px;
        }

        .hero h1 span {
            color: var(--purple-light);
        }

        .hero p {
            color: #c5c6d6;
            font-size: 16px;
            line-height: 1.9;
            max-width: 590px;
        }

        .hero-button {
            display: inline-flex;
            margin-top: 18px;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            background: var(--purple);
            color: white;
            border-radius: 50px;
            padding: 14px 24px;
            font-weight: 700;
            transition: .25s;
        }

        .hero-button:hover {
            background: #7967e8;
            color: white;
            transform: translateY(-3px);
        }

        /* SEARCH */

        .search-wrapper {
            position: relative;
            z-index: 3;
            margin-top: -42px;
        }

        .search-box {
            background: white;
            border: 1px solid #eeeef5;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 15px 50px rgba(27,25,58,.08);
        }

        .search-box .form-control,
        .search-box .form-select {
            min-height: 52px;
            border-color: #e9e9f1;
            border-radius: 11px;
            font-size: 14px;
            box-shadow: none;
        }

        .search-box .form-control:focus,
        .search-box .form-select:focus {
            border-color: var(--purple);
        }

        /* EVENT SECTION */

        .event-section {
            padding: 85px 0 30px;
        }

        .section-eyebrow {
            color: #8b7ae9;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .section-title {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(27px, 3vw, 38px);
            font-weight: 800;
            letter-spacing: -1px;
            margin-top: 10px;
        }

        .section-description {
            color: var(--muted);
            font-size: 15px;
        }

        .event-card {
            height: 100%;
            border: 1px solid #eeeeF5;
            border-radius: 18px;
            background: white;
            overflow: hidden;
            transition: .3s ease;
        }

        .event-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 40px rgba(32,28,73,.09);
            border-color: #e1dcff;
        }

        .event-cover {
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at 30% 25%, rgba(255,255,255,.18), transparent 35%),
                linear-gradient(135deg, #282343, #7565c7);
            color: rgba(255,255,255,.8);
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 50px;
            letter-spacing: 5px;
        }

        .event-body {
            padding: 25px;
        }

        .category-label {
            display: inline-block;
            padding: 7px 12px;
            background: #f0edff;
            color: #7060c9;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }

        .event-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 18px;
            line-height: 1.5;
            margin: 16px 0 10px;
        }

        .event-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            min-height: 48px;
        }

        .event-meta {
            color: #777b91;
            font-size: 12px;
            margin-top: 13px;
        }

        .event-meta strong {
            color: #393b50;
        }

        .event-footer {
            border-top: 1px solid #f0f0f5;
            margin-top: 20px;
            padding-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .status-label {
            font-size: 11px;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 50px;
            background: #f3f3f7;
            color: #666a7c;
        }

        .detail-link {
            color: #7564d5;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
        }

        .detail-link:hover {
            color: #4938b2;
        }

        .empty-state {
            border: 1px solid #eeeef5;
            background: white;
            border-radius: 18px;
            padding: 65px 20px;
        }

        /* FOOTER */

        footer {
            margin-top: 90px;
            padding: 55px 0 25px;
            background: var(--dark);
            color: #b9bbcd;
        }

        .footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-align: left;
        }

        .footer-brand .brand-name {
            font-size: 18px;
        }

        .footer-description {
            color: #989bb2;
            font-size: 13px;
            line-height: 1.8;
            max-width: 400px;
            margin: 22px auto;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding-top: 22px;
            margin-top: 35px;
            color: #777a91;
            font-size: 12px;
        }

        @media (max-width: 767px) {
            .hero {
                padding: 75px 0 90px;
            }

            .hero h1 {
                letter-spacing: -1px;
            }

            .hero::after {
                font-size: 180px;
                right: -20px;
                bottom: -45px;
            }

            .search-box {
                padding: 17px;
            }

            .event-section {
                padding-top: 65px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="brand" href="{{ route('home') }}">
            <svg class="brand-mark" viewBox="0 0 100 100" aria-label="Lexewu logo">
                <defs>
                    <linearGradient id="lexewuGradient" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#c4b5fd"/>
                        <stop offset="55%" stop-color="#9280f8"/>
                        <stop offset="100%" stop-color="#5968c8"/>
                    </linearGradient>
                </defs>
                <path d="M50 8 L76 24 L91 52 L74 78 L48 91 L19 78 L8 54 L23 25 Z"
                    fill="none" stroke="url(#lexewuGradient)" stroke-width="7"
                    stroke-linejoin="bevel"/>
                <path d="M37 29 L27 65 L63 65"
                    fill="none" stroke="url(#lexewuGradient)" stroke-width="8"
                    stroke-linecap="square"/>
            </svg>

            <div>
                <div class="brand-name">LEX<span>EWU</span></div>
                <span class="brand-tagline">EVENT WORLD UPDATE</span>
                <span class="brand-since">SINCE 2026</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu"
            aria-controls="navbarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3 mt-3 mt-lg-0">

                <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                <a class="nav-link" href="{{ route('events.index') }}">Jelajahi Event</a>

                @auth
                    <a class="nav-link"
                        href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
                        Dashboard
                    </a>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Masuk</a>

                    <a class="btn btn-lexewu ms-lg-2"
                        href="{{ route('register') }}">
                        Daftar Sekarang
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container hero-content">
        <div class="row">
            <div class="col-lg-8">

                <span class="hero-label">EVENT WORLD UPDATE</span>

                <h1>
                    Temukan Event.<br>
                    <span>Raih Pengalaman Baru.</span>
                </h1>

                <p>
                    Jelajahi berbagai acara menarik, temukan pengalaman
                    yang berbeda, dan pilih event yang sesuai dengan
                    minatmu. Semua informasi event dalam satu platform.
                </p>

                <a href="#daftar-event" class="hero-button">
                    Jelajahi Event <span aria-hidden="true">↗</span>
                </a>

            </div>
        </div>
    </div>
</section>

<!-- SEARCH -->
<div class="container search-wrapper">
    <form action="{{ route('events.index') }}" method="GET" class="search-box">
        <div class="row g-3">

            <div class="col-md-7">
                <input type="text" name="search"
                    class="form-control"
                    placeholder="Cari nama event yang kamu inginkan..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-lexewu">
                    Cari Event
                </button>
            </div>

        </div>
    </form>
</div>

<!-- EVENTS -->
<section class="container event-section" id="daftar-event">

    <div class="mb-4">
        <span class="section-eyebrow">Discover what's happening</span>
        <h2 class="section-title">Jelajahi Event</h2>
        <p class="section-description">
            Temukan acara menarik dan pengalaman baru berikutnya.
        </p>
    </div>

    <div class="row g-4">

        @forelse ($events as $event)

            <div class="col-md-6 col-lg-4">

                <article class="event-card">

                    <div class="event-cover">
                        <span>LEXEWU</span>
                    </div>

                    <div class="event-body">

                        <span class="category-label">
                            {{ $event->category->name }}
                        </span>

                        <h3 class="event-title">
                            {{ $event->title }}
                        </h3>

                        <p class="event-description">
                            {{ \Illuminate\Support\Str::limit($event->description, 105) }}
                        </p>

                        <div class="event-meta">
                            <strong>Lokasi</strong><br>
                            {{ $event->location }}
                        </div>

                        <div class="event-meta">
                            <strong>Tanggal Event</strong><br>
                            {{ \Carbon\Carbon::parse($event->start_date)->format('d M Y, H:i') }}
                        </div>

                        <div class="event-footer">

                            <span class="status-label">
                                {{ ucfirst($event->status) }}
                            </span>

                            <a href="{{ route('events.show', $event->id) }}"
                                class="detail-link">
                                Lihat Detail ↗
                            </a>

                        </div>
                    </div>

                </article>
            </div>

        @empty

            <div class="col-12">
                <div class="empty-state text-center">

                    <div class="section-eyebrow mb-2">No event found</div>

                    <h4 class="fw-bold">Event belum ditemukan</h4>

                    <p class="text-secondary mb-0">
                        Coba gunakan kata kunci atau kategori lainnya.
                    </p>

                </div>
            </div>

        @endforelse

    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container text-center">

        <div class="footer-brand">
            <svg class="brand-mark" viewBox="0 0 100 100" aria-label="Lexewu logo">
                <defs>
                    <linearGradient id="footerGradient" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="#c4b5fd"/>
                        <stop offset="55%" stop-color="#9280f8"/>
                        <stop offset="100%" stop-color="#5968c8"/>
                    </linearGradient>
                </defs>
                <path d="M50 8 L76 24 L91 52 L74 78 L48 91 L19 78 L8 54 L23 25 Z"
                    fill="none" stroke="url(#footerGradient)" stroke-width="7"
                    stroke-linejoin="bevel"/>
                <path d="M37 29 L27 65 L63 65"
                    fill="none" stroke="url(#footerGradient)" stroke-width="8"
                    stroke-linecap="square"/>
            </svg>

            <div>
                <div class="brand-name">LEX<span>EWU</span></div>
                <span class="brand-tagline">EVENT WORLD UPDATE</span>
                <span class="brand-since">SINCE 2026</span>
            </div>
        </div>

        <p class="footer-description">
            Satu platform untuk menemukan berbagai event,
            menjelajahi pengalaman baru, dan terhubung dengan
            acara yang sesuai dengan minatmu.
        </p>

        <div class="footer-bottom">
            © {{ date('Y') }} LEXEWU — Event World Update. All rights reserved.
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
