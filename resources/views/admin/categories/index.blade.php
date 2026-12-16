<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #0b1020;
            color: #f4f2ff;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #11182b;
            border-bottom: 1px solid #27304a;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            color: #b9a5ff;
            letter-spacing: 1px;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .content-card {
            background: #151e33;
            border: 1px solid #293550;
            border-radius: 16px;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #e9e7f5;
            --bs-table-border-color: #293550;
            vertical-align: middle;
        }

        .table thead th {
            color: #a99acb;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 18px 14px;
        }

        .table tbody td {
            padding: 18px 14px;
        }

        .muted {
            color: #9ca8c0;
        }

        .btn-purple {
            background: #8b70e8;
            color: white;
            border: none;
        }

        .btn-purple:hover {
            background: #765bd2;
            color: white;
        }

        .btn-edit {
            background: #273653;
            color: #c7b8ff;
            border: 1px solid #465477;
        }

        .btn-edit:hover {
            background: #354567;
            color: white;
        }

        .count-badge {
            background: #282344;
            color: #c8baff;
            padding: 6px 11px;
            border-radius: 20px;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #35415c;
            color: white;
        }

        .form-control:focus {
            background: #0f172a;
            color: white;
            border-color: #9b82f5;
            box-shadow: 0 0 0 3px rgba(155, 130, 245, .15);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container py-2">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand brand">
            LEXEWU
        </a>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light">
            Kembali ke Dashboard
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="muted mb-1">ADMINISTRATION</p>
            <h1 class="page-title mb-2">Kelola Kategori</h1>
            <p class="muted mb-0">Atur kategori untuk mengelompokkan event LEXEWU.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-purple px-4 py-2">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="content-card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Kategori</h5>
            <span class="muted small">{{ $categories->total() }} kategori</span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Event</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>

                            <td class="fw-semibold">
                                {{ $category->name }}
                            </td>

                            <td class="muted">
                                {{ $category->description ?: 'Tidak ada deskripsi' }}
                            </td>

                            <td>
                                <span class="count-badge">
                                    {{ $category->events_count }} Event
                                </span>
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn btn-sm btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center muted py-5">
                                Belum ada kategori yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
