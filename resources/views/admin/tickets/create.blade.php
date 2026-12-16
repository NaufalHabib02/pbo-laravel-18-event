<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Tiket — LEXEWU</title>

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

        .form-card {
            background: white;
            border: 1px solid #ececf3;
            border-radius: 17px;
            padding: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            border: 1px solid #e4e3ed;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(146, 128, 248, .15);
        }

        .btn-purple {
            background: var(--purple);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-purple:hover {
            background: #7966e5;
            color: white;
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
            LEXEWU / ADMIN / TIKET / TAMBAH
        </p>

        <h2 class="page-heading">
            Tambah Tiket
        </h2>

        <p class="muted mb-0">
            Tambahkan jenis tiket baru untuk event yang tersedia.
        </p>

    </div>


    {{-- FORM --}}
    <div class="form-card">

        <form action="{{ route('admin.tickets.store') }}" method="POST">

            @csrf

            {{-- EVENT --}}
            <div class="mb-4">

                <label for="event_id" class="form-label">
                    Pilih Event
                </label>

                <select name="event_id"
                        id="event_id"
                        class="form-select @error('event_id') is-invalid @enderror"
                        required>

                    <option value="">
                        -- Pilih Event --
                    </option>

                    @foreach($events as $event)

                        <option value="{{ $event->id }}"
                            {{ old('event_id') == $event->id ? 'selected' : '' }}>

                            {{ $event->title }}

                        </option>

                    @endforeach

                </select>

                @error('event_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- NAMA TIKET --}}
            <div class="mb-4">

                <label for="name" class="form-label">
                    Nama Tiket
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Contoh: Regular, VIP, VVIP"
                       value="{{ old('name') }}"
                       required>

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- DESKRIPSI --}}
            <div class="mb-4">

                <label for="description" class="form-label">
                    Deskripsi Tiket
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Jelaskan fasilitas atau keuntungan tiket...">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- HARGA DAN KUOTA --}}
            <div class="row g-3">

                <div class="col-md-6">

                    <label for="price" class="form-label">
                        Harga Tiket (Rp)
                    </label>

                    <input type="number"
                           name="price"
                           id="price"
                           class="form-control @error('price') is-invalid @enderror"
                           placeholder="Contoh: 25000"
                           value="{{ old('price') }}"
                           min="0"
                           step="0.01"
                           required>

                    @error('price')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6">

                    <label for="quota" class="form-label">
                        Kuota Tiket
                    </label>

                    <input type="number"
                           name="quota"
                           id="quota"
                           class="form-control @error('quota') is-invalid @enderror"
                           placeholder="Contoh: 100"
                           value="{{ old('quota') }}"
                           min="1"
                           step="1"
                           required>

                    @error('quota')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            {{-- INFORMASI --}}
            <div class="alert alert-info mt-4 small">
                <strong>Informasi:</strong>
                Tiket baru akan memiliki jumlah terjual sebesar 0.
                Pastikan event, harga, dan kuota sudah benar sebelum menyimpan.
            </div>


            {{-- TOMBOL --}}
            <div class="d-flex flex-wrap gap-2 mt-4">

                <button type="submit" class="btn-purple">
                    Simpan Tiket
                </button>

                <a href="{{ route('admin.tickets.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

            </div>

        </form>

    </div>


    <div class="mt-4">
        <a href="{{ route('admin.tickets.index') }}"
           class="text-decoration-none muted small">
            ← Kembali ke Daftar Tiket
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
