<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f7f7fb;
            color: #25243a;
            font-family: 'DM Sans', sans-serif;
        }
        .navbar {
            background: #111322;
        }
        .brand {
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .page-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }
        .form-card {
            background: #fff;
            border: 1px solid #ecebf3;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(20, 20, 50, .04);
        }
        .form-label {
            font-weight: 600;
        }
        .form-control, .form-select {
            padding: 11px 13px;
            border-radius: 9px;
        }
        .btn-purple {
            background: #9280f8;
            color: #fff;
            border: none;
            padding: 11px 20px;
            border-radius: 9px;
            font-weight: 700;
        }
        .btn-purple:hover {
            background: #7d69e8;
            color: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('admin.dashboard') }}">LEXEWU</a>
        <a href="{{ route('admin.events.index') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Daftar Event
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="mb-4">
        <h2 class="page-title">Edit Event</h2>
        <p class="text-secondary mb-0">Perbarui informasi event LEXEWU.</p>
    </div>

    <div class="form-card">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Event</label>
                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $event->title) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id', $event->category_id) == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control"
                    rows="4"
                    required
                >{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input
                    type="text"
                    name="location"
                    class="form-control"
                    value="{{ old('location', $event->location) }}"
                    required
                >
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal dan Waktu Mulai</label>
                    <input
                        type="datetime-local"
                        name="start_date"
                        class="form-control"
                        value="{{ old('start_date', \Carbon\Carbon::parse($event->start_date)->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal dan Waktu Selesai</label>
                    <input
                        type="datetime-local"
                        name="end_date"
                        class="form-control"
                        value="{{ old('end_date', \Carbon\Carbon::parse($event->end_date)->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Status Event</label>
                <select name="status" class="form-select" required>
                    @foreach ([
                        'upcoming' => 'Upcoming',
                        'ongoing' => 'Ongoing',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled'
                    ] as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('status', $event->status) === $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-purple">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-light border">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>

</body>
</html>
