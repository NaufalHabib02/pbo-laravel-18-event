<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Event — LEXEWU</title>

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

        .page-heading {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .muted { color: var(--muted); }

        .content-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(20, 20, 50, .025);
        }

        .form-label {
            font-weight: 700;
            font-size: 14px;
        }

        .form-control, .form-select {
            border-color: #e6e6ef;
            border-radius: 9px;
            padding: 11px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 .2rem rgba(146, 128, 248, .13);
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            font-weight: 700;
        }

        .btn-purple:hover {
            background: #806be8;
            color: white;
        }

        .required { color: #dc3545; }

        @media (max-width: 768px) {
            .content-card { padding: 18px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            LEXE<span>WU</span>
        </a>

        <a href="{{ route('admin.events.index') }}" class="nav-link-custom">
            Kembali ke Daftar Event
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <p class="muted small mb-1">ADMINISTRATION / EVENT MANAGEMENT</p>
        <h1 class="page-heading mb-1">Tambah Event Baru</h1>
        <p class="muted mb-0">Lengkapi informasi untuk membuat event baru di LEXEWU.</p>
    </div>

    <div class="content-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($categories->isEmpty())
            <div class="alert alert-warning">
                Belum ada kategori. Tambahkan kategori terlebih dahulu sebelum membuat event.
            </div>
        @endif

        <form action="{{ route('admin.events.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Event <span class="required">*</span></label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}"
                    placeholder="Contoh: LEXEWU Creative Festival"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Event <span class="required">*</span></label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Event <span class="required">*</span></label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="5"
                    placeholder="Jelaskan informasi dan kegiatan event..."
                    required
                >{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi Event <span class="required">*</span></label>
                <input
                    type="text"
                    name="location"
                    class="form-control"
                    value="{{ old('location') }}"
                    placeholder="Contoh: Kampus UMPRI"
                    required
                >
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal dan Waktu Mulai <span class="required">*</span></label>
                    <input
                        type="datetime-local"
                        name="start_date"
                        class="form-control"
                        value="{{ old('start_date') }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal dan Waktu Selesai <span class="required">*</span></label>
                    <input
                        type="datetime-local"
                        name="end_date"
                        class="form-control"
                        value="{{ old('end_date') }}"
                        required
                    >
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Event <span class="required">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="upcoming" @selected(old('status', 'upcoming') === 'upcoming')>Upcoming</option>
                    <option value="ongoing" @selected(old('status') === 'ongoing')>Ongoing</option>
                    <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-purple" @disabled($categories->isEmpty())>
                    Simpan Event
                </button>

                <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                    Batal
                </a>
            </div>

        </form>
    </div>

    <div class="text-center mt-4 muted small">
        © {{ date('Y') }} LEXEWU — One Platform, A Thousand Experiences.
    </div>

</main>

</body>
</html>
