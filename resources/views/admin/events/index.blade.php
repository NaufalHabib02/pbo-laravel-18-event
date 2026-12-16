<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Event — LEXEWU</title>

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

        * { box-sizing: border-box; }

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

        .brand span { color: var(--purple-light); }

        .nav-link-custom {
            color: #d4d4e2;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-link-custom:hover { color: white; }

        .page-heading {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .muted { color: var(--muted); }

        .content-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(20, 20, 50, .025);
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
            background: #806be8;
            color: white;
        }

        .form-control, .form-select {
            border-color: #e6e6ef;
            border-radius: 9px;
            padding: 10px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 .2rem rgba(146, 128, 248, .13);
        }

        .table thead th {
            background: #f8f7fc;
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            border-radius: 30px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-upcoming { background: #eeeaff; color: #7058d8; }
        .status-ongoing { background: #e1f7ed; color: #188454; }
        .status-completed { background: #e9edf3; color: #596273; }
        .status-cancelled { background: #ffe8e8; color: #c33b3b; }

        .btn-action {
            border-radius: 8px;
            padding: 6px 11px;
            font-size: 12px;
            font-weight: 700;
        }

        .pagination { margin-bottom: 0; }

        .page-link {
            color: #7058d8;
            border-color: #ececf3;
        }

        .page-item.active .page-link {
            background: var(--purple);
            border-color: var(--purple);
        }

        @media (max-width: 768px) {
            .content-card { padding: 16px; }
            .page-heading { font-size: 24px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            LEXE<span>WU</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom">Dashboard</a>
            <a href="{{ route('admin.checkin.index') }}" class="nav-link-custom">QR Check-in</a>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="muted mb-1 small">ADMINISTRATION / EVENT MANAGEMENT</p>
            <h1 class="page-heading mb-1">Kelola Event</h1>
            <p class="muted mb-0">Kelola seluruh informasi event LEXEWU.</p>
        </div>

        <a href="{{ route('admin.events.create') }}" class="btn btn-purple">
            + Tambah Event
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-card">

        <form method="GET" action="{{ route('admin.events.index') }}" class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Cari Event</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Masukkan nama event..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold">Status Event</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="upcoming" @selected(request('status') === 'upcoming')>Upcoming</option>
                    <option value="ongoing" @selected(request('status') === 'ongoing')>Ongoing</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-purple flex-grow-1">Filter</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Event</h5>
            <span class="muted small">{{ $events->total() }} event ditemukan</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Tiket</th>
                        <th>Pendaftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $event->title }}</div>
                                <small class="muted">ID Event: #{{ $event->id }}</small>
                            </td>

                            <td>{{ $event->category->name ?? '-' }}</td>

                            <td>{{ $event->location }}</td>

                            <td>
                                <div>{{ \Carbon\Carbon::parse($event->start_date)->format('d M Y') }}</div>
                                <small class="muted">
                                    {{ \Carbon\Carbon::parse($event->start_date)->format('H:i') }}
                                </small>
                            </td>

                            <td>{{ $event->tickets_count }}</td>

                            <td>{{ $event->registrations_count }}</td>

                            <td>
                                <span class="status status-{{ $event->status }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a
                                        href="{{ route('admin.events.edit', $event) }}"
                                        class="btn btn-sm btn-outline-primary btn-action"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.events.destroy', $event) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus event ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <h6 class="fw-bold">Belum ada event ditemukan</h6>
                                <p class="muted small mb-0">
                                    Coba ubah kata pencarian atau tambahkan event baru.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $events->links('pagination::bootstrap-5') }}
        </div>

    </div>

    <div class="text-center mt-4 muted small">
        © {{ date('Y') }} LEXEWU — One Platform, A Thousand Experiences.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
