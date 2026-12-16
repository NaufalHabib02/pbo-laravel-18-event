<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>QR Check-in — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body {
            background: #0b1020;
            color: #f8fafc;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #11182b;
            border-bottom: 1px solid #293550;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .brand span {
            color: #a78bfa;
        }

        .main-card {
            background: #151e33;
            border: 1px solid #293550;
            border-radius: 18px;
            padding: 28px;
        }

        .muted {
            color: #9ca9c0;
        }

        #reader {
            background: white;
            color: #111827;
            border-radius: 12px;
            overflow: hidden;
            max-width: 500px;
            margin: 20px auto;
        }

        #result {
            display: none;
            border-radius: 12px;
            padding: 18px;
            margin-top: 20px;
        }

        .result-success {
            display: block !important;
            background: #153d2b;
            border: 1px solid #26784d;
            color: #86efac;
        }

        .result-error {
            display: block !important;
            background: #4a2028;
            border: 1px solid #8b3545;
            color: #fca5a5;
        }

        .btn-purple {
            background: #8b5cf6;
            border: none;
            color: white;
            font-weight: 700;
            padding: 12px 20px;
            border-radius: 10px;
        }

        .btn-purple:hover {
            background: #7c3aed;
            color: white;
        }

        .participant-info {
            margin-top: 12px;
            color: #f8fafc;
        }

        .participant-info p {
            margin-bottom: 7px;
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Dashboard Admin
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">QR Check-in Peserta</h2>

        <p class="muted">
            Pindai QR E-Ticket peserta untuk memvalidasi kehadiran.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="main-card text-center">

                <h5 class="fw-bold">Pemindai QR Code</h5>

                <p class="muted small">
                    Izinkan akses kamera untuk mulai memindai tiket peserta.
                </p>

                <div id="reader"></div>

                <div id="result"></div>

                <p class="muted small mt-3 mb-0">
                    Pastikan peserta menunjukkan E-Ticket yang sudah dibayar.
                </p>

            </div>

        </div>
    </div>

</div>

<script>
    const resultBox = document.getElementById('result');

    let processing = false;

    function showResult(type, message, data = null) {
        resultBox.className = type === 'success'
            ? 'result-success text-start'
            : 'result-error text-start';

        let content = `<h5 class="fw-bold">${message}</h5>`;

        if (data) {
            content += `
                <div class="participant-info">
                    <p><strong>Peserta:</strong> ${data.participant}</p>
                    <p><strong>Event:</strong> ${data.event}</p>
                    <p><strong>Tiket:</strong> ${data.ticket}</p>
                    <p><strong>Kode Pendaftaran:</strong> ${data.registration_code}</p>
                    <p><strong>Kode Check-in:</strong> ${data.check_in_code}</p>
                    <p><strong>Waktu:</strong> ${data.checked_in_at}</p>
                </div>
            `;
        }

        resultBox.innerHTML = content;
    }

    async function onScanSuccess(decodedText) {

        if (processing) {
            return;
        }

        processing = true;

        try {
            const response = await fetch(
                "{{ route('admin.checkin.verify') }}",
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },

                    body: JSON.stringify({
                        code: decodedText
                    })
                }
            );

            const result = await response.json();

            if (response.ok && result.success) {
                showResult(
                    'success',
                    'Check-in berhasil! Peserta telah terdaftar hadir.',
                    result.data
                );
            } else {
                showResult(
                    'error',
                    result.message || 'Tiket tidak valid.'
                );
            }

        } catch (error) {

            showResult(
                'error',
                'Terjadi kesalahan saat menghubungi server.'
            );

        } finally {

            setTimeout(() => {
                processing = false;
            }, 2500);

        }
    }

    function onScanFailure(error) {
        // Pemindaian masih berlangsung.
    }

    const scanner = new Html5QrcodeScanner(
        'reader',
        {
            fps: 10,
            qrbox: {
                width: 230,
                height: 230
            },
            rememberLastUsedCamera: true
        },
        false
    );

    scanner.render(onScanSuccess, onScanFailure);
</script>

</body>
</html>
