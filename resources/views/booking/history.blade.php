<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan | MARTANA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f5f8f6;
            color: #173b30;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background: #fff;
            padding: 18px max(24px, calc((100% - 1130px) / 2));
            box-shadow: 0 2px 12px rgba(0,40,30,.06);
        }
        .brand {
            color: #00664e;
            font-size: 23px;
            font-weight: 900;
        }
        .brand small {
            font-size: 11px;
            letter-spacing: 2px;
        }
        .hero {
            padding: 45px max(24px, calc((100% - 1130px) / 2));
            background: linear-gradient(110deg, #004b3a, #078568);
            color: white;
        }
        .hero h1 {
            font-weight: 800;
            font-size: 38px;
        }
        .content {
            max-width: 1130px;
            margin: 35px auto;
            padding: 0 24px;
        }
        .order-card {
            background: white;
            border: 1px solid #e4ece8;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 18px;
            box-shadow: 0 5px 18px rgba(0,50,35,.05);
        }
        .order-title {
            font-size: 19px;
            font-weight: 800;
        }
        .detail {
            color: #64748b;
            font-size: 13px;
            margin-top: 9px;
        }
        .detail strong {
            color: #173b30;
        }
        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }
        .pending {
            background: #fff4d6;
            color: #a16207;
        }
        .confirmed {
            background: #dcfce7;
            color: #15803d;
        }
        .other {
            background: #fee2e2;
            color: #b91c1c;
        }
        .empty {
            background: white;
            padding: 55px 20px;
            border-radius: 16px;
            text-align: center;
            border: 1px dashed #cbd5e1;
        }
        .empty i {
            font-size: 45px;
            color: #078568;
        }
        .receipt-btn {
            background: #00664e;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }
        .receipt-btn:hover {
            background: #004b3a;
            color: white;
        }
        @media(max-width: 600px) {
            .hero h1 { font-size: 29px; }
            .content { padding: 0 16px; }
            .order-card { padding: 17px; }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand brand text-decoration-none" href="{{ route('home') }}">
        <i class="bi bi-dribbble me-2"></i>
        MARTANA <small>SPORT</small>
    </a>
    <div class="ms-auto">
        <a href="{{ route('profile.index') }}" class="btn btn-outline-success btn-sm">
            <i class="bi bi-person me-1"></i> Profil
        </a>
    </div>
</nav>

<section class="hero">
    <h1>Riwayat Pesanan</h1>
    <p class="mb-0">Pantau status booking dan pembayaran lapangan Anda.</p>
</section>

<main class="content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Pesanan Saya</h5>
        <a href="{{ route('booking.index') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Booking Lagi
        </a>
    </div>

    @forelse ($bookings as $booking)

        <div class="order-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <div class="order-title">
                        {{ $booking->court->name ?? 'Lapangan' }}
                    </div>
                    <div class="detail">
                        Pesanan #{{ $booking->id }}
                    </div>
                </div>

                @if ($booking->status === 'pending')
                    <span class="status pending">Menunggu Konfirmasi</span>
                @elseif ($booking->status === 'confirmed')
                    <span class="status confirmed">Dikonfirmasi</span>
                @else
                    <span class="status other">{{ ucfirst($booking->status) }}</span>
                @endif
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <div class="detail">
                        <i class="bi bi-calendar3 me-2"></i>
                        Tanggal:
                        <strong>
                            {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}
                        </strong>
                    </div>

                    <div class="detail">
                        <i class="bi bi-clock me-2"></i>
                        Waktu:
                        <strong>
                            {{ substr($booking->start_time, 0, 5) }}
                            – {{ substr($booking->end_time, 0, 5) }}
                        </strong>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail">
                        <i class="bi bi-credit-card me-2"></i>
                        Metode Pembayaran:
                        <strong>{{ strtoupper($booking->payment_method ?? 'Belum dipilih') }}</strong>
                    </div>

                    <div class="detail">
                        <i class="bi bi-wallet2 me-2"></i>
                        Total:
                        <strong>
                            Rp{{ number_format($booking->total_price, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end flex-wrap gap-2">

                @if ($booking->status === 'pending' && !$booking->payment_method)
                    <a href="{{ route('payment.show', $booking->id) }}"
                       class="btn btn-outline-success btn-sm">
                        Lanjutkan Pembayaran
                    </a>
                @endif

                @if ($booking->status === 'confirmed')
                    <a href="{{ route('payment.receipt', $booking->id) }}"
                       class="receipt-btn">
                        <i class="bi bi-printer me-1"></i>
                        Cetak Kwitansi
                    </a>
                @endif

            </div>

        </div>

    @empty

        <div class="empty">
            <i class="bi bi-receipt"></i>
            <h5 class="fw-bold mt-3">Belum Ada Pesanan</h5>
            <p class="text-muted">Pesanan booking Anda akan muncul di halaman ini.</p>
            <a href="{{ route('booking.index') }}" class="btn btn-success">
                Mulai Booking
            </a>
        </div>

    @endforelse

</main>

</body>
</html>