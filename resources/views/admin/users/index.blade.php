<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Peserta — LEXEWU</title>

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
            font-size: 13px;
            font-weight: 600;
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

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-purple:hover {
            background: #7966e5;
            color: white;
        }

        .btn-edit {
            background: #fff3d6;
            color: #946700;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-delete {
            background: #fde8eb;
            color: #a43d48;
            border: none;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-delete:hover {
            background: #f8d4d9;
        }

        .participant-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            background: #f0edff;
            color: #6746bd;
            font-size: 10px;
            font-weight: 800;
        }

        .form-control {
            border-color: #e5e5ef;
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 .2rem rgba(146, 128, 248, .15);
        }

        footer {
            padding: 30px 0;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .content-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">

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
            LEXEWU / ADMIN PANEL / PESERTA
        </p>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h2 class="page-heading mb-2">
                    Manajemen Peserta
                </h2>

                <p class="muted mb-0">
                    Kelola akun peserta yang terdaftar di platform LEXEWU.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}" class="btn-purple">
                + Tambah Peserta
            </a>

        </div>

        {{-- NAVIGASI ADMIN --}}
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm">
                Dashboard
            </a>

            <a href="{{ route('admin.events.index') }}" class="btn btn-outline-dark btn-sm">
                Event
            </a>

            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark btn-sm">
                Kategori
            </a>

            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-dark btn-sm">
                Tiket
            </a>

            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-dark btn-sm">
                Laporan Penjualan
            </a>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- TABEL PESERTA --}}
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

            <div>
                <h5 class="fw-bold mb-1">
                    Data Peserta
                </h5>

                <p class="muted small mb-0">
                    Daftar akun peserta LEXEWU.
                </p>
            </div>

            <span class="badge text-bg-light">
                {{ $users->total() }} Total Peserta
            </span>

        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 mb-4">

            <div class="col-md-9">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama atau email peserta..."
                    value="{{ $search }}"
                >
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">
                    Cari
                </button>

                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </form>

        <p class="muted small mb-3">
            Menampilkan {{ $users->count() }} dari {{ $users->total() }} peserta.
        </p>

        {{-- DATA --}}
        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Total Pendaftaran</th>
                        <th>Tanggal Bergabung</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $index => $user)

                        <tr>
                            <td>
                                {{ $users->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                                <div class="muted small">Peserta LEXEWU</div>
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>
                                <span class="participant-badge">
                                    {{ $user->registrations_count }} Pendaftaran
                                </span>
                            </td>

                            <td>
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun peserta ini?')">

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
                            <td colspan="6" class="text-center py-5">

                                <h6 class="fw-bold">
                                    Belum Ada Peserta
                                </h6>

                                <p class="muted small mb-0">
                                    Data peserta yang sesuai belum ditemukan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $users->links() }}
        </div>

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
