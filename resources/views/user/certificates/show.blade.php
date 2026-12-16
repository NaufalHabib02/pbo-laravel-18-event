<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Lexewu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #0b1020;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #11182b;
            border-bottom: 1px solid #29314a;
            padding: 18px 0;
        }

        .brand {
            color: #fff;
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 22px;
        }

        .brand span {
            color: #a78bfa;
        }

        .certificate-wrapper {
            max-width: 1050px;
            margin: 55px auto;
            padding: 15px;
        }

        .certificate {
            background: #fff;
            color: #18213a;
            padding: 65px 75px;
            text-align: center;
            border: 12px solid #a78bfa;
            outline: 2px solid #6d54bb;
            outline-offset: -22px;
            position: relative;
        }

        .certificate-label {
            color: #7c65c7;
            letter-spacing: 5px;
            font-weight: 800;
            font-size: 13px;
        }

        .certificate h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(32px, 5vw, 54px);
            font-weight: 800;
            letter-spacing: 3px;
            margin-top: 20px;
        }

        .divider {
            width: 120px;
            height: 4px;
            background: #a78bfa;
            margin: 25px auto;
        }

        .participant-name {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800;
            color: #7355bd;
            margin: 20px 0;
        }

        .event-name {
            font-weight: 800;
            font-size: 22px;
            margin-top: 10px;
        }

        .certificate-footer {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-top: 65px;
        }

        .footer-item {
            width: 45%;
            border-top: 1px solid #8b91a3;
            padding-top: 12px;
            font-size: 13px;
        }

        .certificate-code {
            margin-top: 35px;
            font-size: 12px;
            color: #777;
            letter-spacing: 1px;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-purple {
            background: #a78bfa;
            color: #111827;
            font-weight: 700;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
        }

        .btn-purple:hover {
            background: #c4b5fd;
            color: #111827;
        }

        @media (max-width: 768px) {
            .certificate {
                padding: 45px 25px;
            }

            .certificate-footer {
                margin-top: 40px;
            }
        }

        @media print {
            body {
                background: #fff;
            }

            .navbar,
            .actions,
            .page-heading {
                display: none !important;
            }

            .certificate-wrapper {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .certificate {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                min-height: 190mm;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a href="{{ route('user.dashboard') }}" class="text-decoration-none brand">
            LEX<span>EWU</span>
        </a>
    </div>
</nav>

<div class="container certificate-wrapper">

    <div class="text-center page-heading mb-4">
        <h3 class="fw-bold">Sertifikat Digital</h3>
        <p class="text-secondary">
            Sertifikat resmi keikutsertaan event Lexewu.
        </p>
    </div>

    <div class="certificate">

        <div class="certificate-label">
            LEXEWU — EVENT WORLD UPDATE
        </div>

        <h1>SERTIFIKAT</h1>

        <div class="divider"></div>

        <p>Diberikan kepada:</p>

        <div class="participant-name">
            {{ $certificate->registration->user->name }}
        </div>

        <p>
            Sebagai bentuk penghargaan atas partisipasi dan kehadiran
            dalam kegiatan:
        </p>

        <div class="event-name">
            {{ $certificate->registration->event->title }}
        </div>

        <p class="mt-3">
            {{ $certificate->registration->event->location }}
        </p>

        <div class="certificate-footer">
            <div class="footer-item">
                <strong>{{ $certificate->issued_at->format('d F Y') }}</strong>
                <br>
                Tanggal Penerbitan
            </div>

            <div class="footer-item">
                <strong>LEXEWU</strong>
                <br>
                Penyelenggara
            </div>
        </div>

        <div class="certificate-code">
            NOMOR SERTIFIKAT:
            <strong>{{ $certificate->certificate_code }}</strong>
        </div>

    </div>

    <div class="actions">
        <a href="{{ route('user.dashboard') }}" class="btn btn-outline-light">
            Kembali
        </a>

        <button onclick="window.print()" class="btn btn-purple">
            Cetak / Simpan PDF
        </button>
    </div>

</div>

</body>
</html>
