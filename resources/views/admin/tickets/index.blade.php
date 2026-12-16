<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Tiket — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #111322;
            --purple: #9280f8;
            --text: #24263b;
            --muted: #777b91;
            --background: #f7f7fb;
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
            color: #c4b8ff;
        }

        .page-heading {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .muted {
            color: var(--muted);
        }

        .content-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 17px;
            padding: 24px;
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-purple:hover {
            background: #7966e5;
            color: white;
        }

        .btn-edit {
            background: #eeeaff;
            color: #6746bd;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: #ded5ff;
            color: #50339d;
        }

        .btn-delete {
            background: #fde8eb;
            color: #a43d48;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-delete:hover {
            background: #f8d4d9;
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

        .ticket-badge {
            background: #eeeaff;
            color: #6746bd;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        .quota-badge {
            background: #e2f6e9;
            color: #28734c;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
        }

        footer {
            padding: 30px 0;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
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

            <span class="text-white small">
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
            LEXEWU / ADMIN / TIKET
        </p>

        <h2 class="page-heading">
            Kelola Tiket
        </h2>

        <p class="muted mb-0">
            Atur nama tiket, harga, kuota, dan event yang tersedia.
        </p>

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


    {{-- DAFTAR TIKET --}}
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">
                    Daftar Tiket
                </h5>

                <p class="muted small mb-0">
                    Semua tiket yang terdaftar pada event LEXEWU.
                </p>
            </div>

            <a href="{{ route('admin.tickets.create') }}"
               class="btn-purple">
                + Tambah Tiket
            </a>

        </div>


        {{-- PENCARIAN --}}
        <form action="{{ route('admin.tickets.index') }}"
              method="GET"
              class="row g-2 mb-4">

            <div class="col-md-9">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama tiket atau event..."
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-3 d-grid">

                <button type="submit" class="btn btn-dark">
                    Cari Tiket
                </button>

            </div>

        </form>


        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Tiket</th>
                        <th>Event</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th>Terjual</th>
                        <th>Sisa Kuota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tickets as $ticket)

                        <tr>

                            <td>
                                {{ $tickets->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $ticket->name }}
                                </strong>

                                @if($ticket->description)
                                    <br>
                                    <small class="muted">
                                        {{ $ticket->description }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                {{ $ticket->event->title ?? '-' }}
                            </td>

                            <td class="fw-bold">
                                Rp{{ number_format((float) $ticket->price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="ticket-badge">
                                    {{ $ticket->quota }}
                                </span>
                            </td>

                            <td>
                                {{ $ticket->sold }}
                            </td>

                            <td>
                                <span class="quota-badge">
                                    {{ max(0, $ticket->quota - $ticket->sold) }}
                                </span>
                            </td>

                            <td style="min-width: 145px;">

                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.tickets.edit', $ticket->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.tickets.destroy', $ticket->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus tiket ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <h6 class="fw-bold">
                                    Belum Ada Tiket
                                </h6>

                                <p class="muted small mb-0">
                                    Silakan tambahkan tiket untuk event terlebih dahulu.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $tickets->links() }}
        </div>

    </div>


    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}"
           class="text-decoration-none muted small">
            ← Kembali ke Dashboard Admin
        </a>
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
