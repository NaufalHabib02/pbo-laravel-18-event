<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket | LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #080b18;
            color: #f8fafc;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #0e1327;
            border-bottom: 1px solid #252b43;
        }

        .brand {
            color: white;
            font-size: 23px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand span {
            color: #a78bfa;
        }

        .ticket-card {
            max-width: 850px;
            margin: 50px auto;
            background: #11182e;
            border: 1px solid #29314d;
            border-radius: 20px;
            overflow: hidden;
        }

        .ticket-header {
            padding: 30px;
            background: linear-gradient(135deg, #25204a, #171d38);
        }

        .ticket-body {
            padding: 30px;
        }

        .info-box {
            background: #1a223b;
            border: 1px solid #303956;
            padding: 17px;
            border-radius: 12px;
            height: 100%;
        }

        .info-label {
            color: #9ca3af;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .qr-section {
            background: white;
            border-radius: 16px;
            padding: 20px;
            width: fit-content;
            margin: 0 auto;
        }

        .qr-section img {
            display: block;
            width: 230px;
            height: 230px;
        }

        .qr-caption {
            color: #cbd5e1;
            font-size: 13px;
        }

        .status-paid {
            background: #14532d;
            color: #86efac;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-print {
            background: #8b5cf6;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 9px;
            font-weight: bold;
        }

        .btn-print:hover {
            background: #7c3aed;
            color: white;
        }

        @media print {
            body {
                background: white !important;
                color: black !important;
            }

            .navbar, .no-print {
                display: none !important;
            }

            .ticket-card {
                background: white !important;
                color: black !important;
                border: 1px solid #ccc;
                margin: 0 auto;
            }

            .ticket-header {
                background: white !important;
                color: black !important;
            }

            .info-box {
                background: white !important;
                color: black !important;
                border: 1px solid #ccc;
            }

            .info-label, .qr-caption {
                color: #555 !important;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a href="{{ route('events.index') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <a href="{{ route('user.dashboard') }}"
           class="btn btn-outline-light btn-sm no-print">
            Dashboard
        </a>
    </div>
</nav>

<div class="container">

    <div class="ticket-card">

        <div class="ticket-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small mb-2"
                         style="color:#c4b5fd; letter-spacing:2px;">
                        Electronic Ticket
                    </div>

                    <h2 class="fw-bold mb-1">
                        {{ $registration->event->title }}
                    </h2>

                    <p class="mb-0 text-white-50">
                        One Platform, A Thousand Experiences.
                    </p>
                </div>

                <span class="status-paid">PAID</span>
            </div>
        </div>

        <div class="ticket-body">

            <h5 class="fw-bold mb-4">Informasi Peserta</h5>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Nama Peserta</div>
                        <div class="info-value">
                            {{ $registration->user->name }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Kode Registrasi</div>
                        <div class="info-value">
                            {{ $registration->registration_code }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Jenis Tiket</div>
                        <div class="info-value">
                            {{ $registration->ticket->name }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Tanggal Event</div>
                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($registration->event->start_date)->translatedFormat('d F Y') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Lokasi Event</div>
                        <div class="info-value">
                            {{ $registration->event->location }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Total Pembayaran</div>
                        <div class="info-value">
                            Rp {{ number_format($registration->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

            </div>

            <hr style="border-color:#303956;">

            <div class="text-center py-4">

                <h5 class="fw-bold mb-2">QR E-Ticket</h5>

                <p class="qr-caption mb-4">
                    Tunjukkan QR Code ini kepada panitia saat melakukan check-in.
                </p>

                <div class="qr-section">
                    <img src="{{ $qrCodeSvg }}"
                         alt="QR E-Ticket {{ $registration->registration_code }}">
                </div>

                <p class="text-white-50 mt-3 small">
                    {{ $registration->registration_code }}
                </p>

                <p class="qr-caption">
                    QR Code ini bersifat unik untuk setiap peserta.
                </p>

            </div>

            <div class="text-center mt-3 no-print">
                <button onclick="window.print()" class="btn btn-print">
                    Cetak E-Ticket
                </button>

                <a href="{{ route('user.dashboard') }}"
                   class="btn btn-outline-light ms-2">
                    Kembali
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
