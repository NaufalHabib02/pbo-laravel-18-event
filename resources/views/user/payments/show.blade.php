<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — LEXEWU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: #0b1020;
            color: #f8fafc;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background: #11182b;
            border-bottom: 1px solid #273149;
        }

        .brand {
            color: white;
            font-weight: 800;
            font-size: 23px;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .brand span {
            color: #a78bfa;
        }

        .payment-card {
            background: #151e33;
            border: 1px solid #293550;
            border-radius: 18px;
            padding: 28px;
        }

        .muted {
            color: #9ca9c0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #293550;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .total {
            color: #c4b5fd;
            font-size: 24px;
            font-weight: 800;
        }

        .btn-purple {
            background: #8b5cf6;
            color: white;
            border: none;
            font-weight: 700;
            padding: 12px;
            border-radius: 10px;
        }

        .btn-purple:hover {
            background: #7c3aed;
            color: white;
        }

        .qr-container {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: inline-block;
        }

        .qr-container img {
            width: 240px;
            max-width: 100%;
        }

        .notice {
            background: #302717;
            border: 1px solid #725626;
            color: #fcd68a;
            border-radius: 10px;
            padding: 13px;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            background: #49391d;
            color: #fcd68a;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-paid {
            background: #16432e;
            color: #86efac;
        }

        .status-rejected {
            background: #4a2028;
            color: #fca5a5;
        }

        @media(max-width: 576px) {
            .payment-card {
                padding: 20px;
            }

            .detail-row {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a href="{{ route('user.dashboard') }}" class="brand">
            LEX<span>EWU</span>
        </a>

        <a href="{{ route('user.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="mb-4">
                <h2 class="fw-bold">Pembayaran Event</h2>
                <p class="muted">
                    Selesaikan pembayaran untuk mendapatkan E-Ticket.
                </p>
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

            <div class="payment-card mb-4">

                <h5 class="fw-bold mb-4">Detail Pendaftaran</h5>

                <div class="detail-row">
                    <span class="muted">Nama Event</span>
                    <strong class="text-end">
                        {{ $registration->event->title }}
                    </strong>
                </div>

                <div class="detail-row">
                    <span class="muted">Kode Pendaftaran</span>
                    <strong>
                        {{ $registration->registration_code }}
                    </strong>
                </div>

                <div class="detail-row">
                    <span class="muted">Jenis Tiket</span>
                    <strong>
                        {{ $registration->ticket->name }}
                    </strong>
                </div>

                <div class="detail-row">
                    <span class="muted">Metode Pembayaran</span>
                    <strong>
                        {{ strtoupper($registration->payment_method ?? 'Belum dipilih') }}
                    </strong>
                </div>

                <div class="detail-row">
                    <span class="muted">Status</span>

                    <span>
                        @if($registration->status === 'paid')
                            <span class="status status-paid">PAID</span>
                        @elseif($registration->status === 'rejected')
                            <span class="status status-rejected">REJECTED</span>
                        @else
                            <span class="status">PENDING</span>
                        @endif
                    </span>
                </div>

                <div class="mt-4">
                    <p class="muted mb-1">Total Pembayaran</p>

                    <div class="total">
                        Rp{{ number_format((float) $registration->total_price, 0, ',', '.') }}
                    </div>
                </div>

            </div>

            @if($registration->status === 'paid')

                <div class="payment-card text-center">
                    <h4 class="fw-bold text-success">
                        Pembayaran Berhasil!
                    </h4>

                    <p class="muted mt-2">
                        Pembayaran telah dikonfirmasi oleh admin.
                        E-Ticket Anda sudah tersedia.
                    </p>

                    <a href="{{ route('tickets.show', $registration->id) }}"
                       class="btn btn-purple w-100 mt-3">
                        Lihat E-Ticket
                    </a>
                </div>

            @elseif($registration->status === 'rejected')

                <div class="payment-card text-center">
                    <h5 class="fw-bold text-danger">
                        Pendaftaran Ditolak
                    </h5>

                    <p class="muted mb-0">
                        Pendaftaran ini telah ditolak oleh admin.
                        Silakan hubungi panitia jika membutuhkan bantuan.
                    </p>
                </div>

            @else

                @if($registration->payment_method === 'qris' && $qrCodeSvg)

                    <div class="payment-card text-center">

                        <h5 class="fw-bold mb-2">
                            QR Pembayaran LEXEWU
                        </h5>

                        <p class="muted mb-4">
                            Pindai QR untuk melihat informasi pembayaran simulasi.
                        </p>

                        <div class="qr-container mb-3">
                            <img src="{{ $qrCodeSvg }}" alt="QR Pembayaran LEXEWU">
                        </div>

                        <div class="notice text-start mb-3">
                            <strong>Perhatian:</strong>
                            QR ini merupakan QR simulasi untuk keperluan demonstrasi.
                            QR ini bukan QRIS asli dan tidak memproses transfer uang.
                            Pembayaran harus diperiksa secara manual oleh admin.
                        </div>

                        <p class="muted small">
                            Kode referensi:
                            {{ $registration->payment_reference }}
                        </p>

                        <p class="muted small mb-0">
                            Setelah pembayaran diperiksa, admin akan mengonfirmasi
                            status pendaftaran Anda.
                        </p>

                    </div>

                @else

                    <div class="payment-card">
                        <h5 class="fw-bold mb-3">Pilih Metode Pembayaran</h5>

                        <form action="{{ route('payments.qris', $registration->id) }}"
                              method="POST"
                              class="mb-3">
                            @csrf

                            <button type="submit" class="btn btn-purple w-100">
                                Pilih QR Payment
                            </button>
                        </form>

                        <div class="text-center muted mb-3">atau</div>

                        <form action="{{ route('payments.cash', $registration->id) }}"
                              method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-outline-light w-100">
                                Bayar Tunai di Lokasi Event
                            </button>
                        </form>
                    </div>

                @endif

            @endif

        </div>
    </div>
</div>

</body>
</html>
