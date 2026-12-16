<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori — LEXEWU</title>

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

        .form-label {
            color: #d8d3ed;
            font-weight: 600;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #35415c;
            color: white;
            padding: 12px;
        }

        .form-control:focus {
            background: #0f172a;
            color: white;
            border-color: #9b82f5;
            box-shadow: 0 0 0 3px rgba(155, 130, 245, .15);
        }

        .form-control::placeholder {
            color: #78849c;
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
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container py-2">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand brand">
            LEXEWU
        </a>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-light">
            Kembali
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <p class="muted mb-1">ADMINISTRATION</p>
        <h1 class="page-title">Edit Kategori</h1>
        <p class="muted">Perbarui informasi kategori yang dipilih.</p>
    </div>

    <div class="content-card p-4 p-md-5" style="max-width: 750px;">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label">Nama Kategori</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control"
                    value="{{ old('name', $category->name) }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Deskripsi Kategori</label>
                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    rows="4"
                    placeholder="Jelaskan kategori event ini..."
                >{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-purple px-4 py-2">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-light px-4 py-2">
                    Batal
                </a>
            </div>

        </form>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
