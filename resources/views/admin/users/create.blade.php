<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta | LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .navbar {
            background: var(--dark);
            padding: 16px 0;
        }

        .brand {
            font-family: 'Manrope', sans-serif;
            font-size: 23px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .brand span {
            color: var(--purple-light);
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        .card {
            border: none;
            border-radius: 18px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #e3e3ed;
        }

        .form-control:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(146, 128, 248, .15);
        }

        .btn-primary {
            background: var(--purple);
            border-color: var(--purple);
            color: white;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #7d69ed;
            border-color: #7d69ed;
        }

        .btn-outline-secondary {
            border-radius: 9px;
        }

        footer {
            color: var(--muted);
            font-size: 13px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white small d-none d-sm-inline">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm" type="submit">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            ← Kembali ke Manajemen Peserta
        </a>

        <h2 class="page-title mb-1">Tambah Peserta</h2>

        <p class="text-muted mb-0">
            Tambahkan akun peserta baru ke platform LEXEWU.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">

            <h5 class="fw-bold mb-1">Informasi Akun</h5>
            <p class="text-muted small mb-4">
                Lengkapi data berikut untuk membuat akun peserta baru.
            </p>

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

            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama lengkap peserta"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="contoh@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Masukkan ulang password"
                        required
                    >
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary px-4 py-2">
                        + Simpan Peserta
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-outline-secondary px-4 py-2">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</main>

<footer class="container text-center py-4">
    © 2026 LEXEWU — One Platform, A Thousand Experiences.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
