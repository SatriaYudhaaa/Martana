<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | MARTANA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --green: #087f5b;
            --green-dark: #075b43;
            --text: #142b25;
            --muted: #718096;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background: #f3f8f5;
        }

        .navbar-martana {
            background: #fff;
            padding: 18px 0;
            box-shadow: 0 3px 18px rgba(0, 0, 0, .05);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--green-dark);
            text-decoration: none;
            font-size: 26px;
            font-weight: 900;
        }

        .brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--green-dark);
        }

        .profile-container {
            max-width: 850px;
            margin: 55px auto;
            padding: 0 18px;
        }

        .profile-card {
            background: #fff;
            border-radius: 24px;
            padding: 38px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .07);
            border: 1px solid #e4eee8;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
            padding-bottom: 28px;
            border-bottom: 1px solid #e7eee9;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #087f5b, #10b981);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 26px;
            font-weight: 800;
            margin: 0;
        }

        .profile-role {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
        }

        .form-label {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .form-control {
            min-height: 52px;
            padding: 12px 16px;
            border: 1px solid #dce7e0;
            border-radius: 12px;
            background: #f9fbfa;
        }

        .form-control:focus {
            border-color: var(--green);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(8, 127, 91, .12);
        }

        .form-control:disabled {
            background: #f3f7f5;
            color: #34463e;
            opacity: 1;
            cursor: default;
        }

        .btn-edit,
        .btn-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 11px 20px;
            border: none;
            border-radius: 12px;
            background: var(--green);
            color: white;
            font-weight: 800;
            transition: .2s;
        }

        .btn-edit:hover,
        .btn-save:hover {
            background: var(--green-dark);
            color: white;
        }

        .btn-cancel {
            min-height: 46px;
            padding: 11px 20px;
            border: 1px solid #d5e5dc;
            border-radius: 12px;
            background: #fff;
            color: #34463e;
            font-weight: 700;
        }

        .btn-cancel:hover {
            background: #f3f7f5;
        }

        .info-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px;
            border-radius: 12px;
            background: #ecfdf5;
            color: #047857;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .hidden {
            display: none !important;
        }


        .history-card {
            margin-top: 24px;
            padding: 32px 38px;
            background: #fff;
            border: 1px solid #e4eee8;
            border-radius: 24px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .07);
        }

        .history-subtitle {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .history-count {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #ecfdf5;
            color: var(--green-dark);
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .history-table {
            min-width: 690px;
            margin: 0;
            vertical-align: middle;
        }

        .history-table thead th {
            padding: 14px 12px;
            border-bottom: 1px solid #e7eee9;
            color: #718096;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .history-table tbody td {
            padding: 17px 12px;
            border-bottom: 1px solid #edf2ee;
            color: #34463e;
            font-size: 13px;
        }

        .history-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .booking-code {
            color: var(--green-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .booking-detail {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 12px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 7px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-waiting {
            background: #fff7e6;
            color: #a16207;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .history-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 11px;
            border: 1px solid #cfe5da;
            border-radius: 9px;
            background: #fff;
            color: var(--green-dark);
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .history-action:hover {
            background: #ecfdf5;
            color: var(--green-dark);
        }

        .history-empty {
            padding: 38px 20px;
            border: 1px dashed #cfe0d5;
            border-radius: 16px;
            background: #fbfdfb;
            text-align: center;
        }

        .history-empty-icon {
            display: inline-flex;
            width: 54px;
            height: 54px;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 50%;
            background: #ecfdf5;
            color: var(--green);
        }

        .history-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            margin-top: 18px;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .history-card {
                padding: 25px 20px;
            }

            .history-card .section-heading {
                align-items: center;
            }

            .history-card .section-title {
                font-size: 18px;
            }

            .history-count {
                font-size: 11px;
                padding: 7px 9px;
            }
        }

        @media (max-width: 600px) {
            .profile-container {
                margin: 25px auto;
            }

            .profile-card {
                padding: 25px 20px;
            }

            .profile-header {
                gap: 15px;
            }

            .avatar {
                width: 65px;
                height: 65px;
                font-size: 27px;
            }

            .profile-name {
                font-size: 21px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .btn-edit {
                padding: 10px 12px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-martana">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/martana-logo.png') }}" alt="MARTANA">
                MARTANA
            </a>

            <a href="{{ route('home') }}" class="back-link">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>
        </div>
    </nav>

    <!-- HALAMAN PROFIL -->
    <main class="profile-container">
        <div class="profile-card">

            <!-- IDENTITAS PELANGGAN -->
            <div class="profile-header">
                <div class="avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <h1 class="profile-name">{{ $user->name }}</h1>
                    <p class="profile-role">Akun Pelanggan MARTANA</p>
                </div>
            </div>

            <!-- JUDUL DAN TOMBOL EDIT -->
            <div class="section-heading">
                <h2 class="section-title">Informasi Pribadi</h2>

                <button
                    type="button"
                    id="editButton"
                    class="btn-edit"
                    onclick="aktifkanEdit()"
                >
                    <i data-lucide="pencil" style="width:18px;height:18px;"></i>
                    Edit Profil
                </button>
            </div>

            <div class="info-box">
                <i data-lucide="shield-check"></i>
                <span id="infoText">
                    Klik tombol Edit Profil untuk memperbarui informasi akunmu.
                </span>
            </div>

            <!-- FORM PROFIL -->
            <form
                id="profileForm"
                action="{{ route('profile.update') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}"
                        required
                        disabled
                    >

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}"
                        required
                        disabled
                    >

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="form-label">
                        Nomor HP
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="08xxxxxxxxxx"
                        pattern="08[0-9]{10}"
                        minlength="12"
                        maxlength="12"
                        required
                        disabled
                    >

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- TOMBOL SIMPAN DAN BATAL -->
                <div id="editActions" class="action-buttons hidden">
                    <button
                        type="button"
                        class="btn-cancel"
                        onclick="batalkanEdit()"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn-save">
                        <i
                            data-lucide="save"
                            style="width:18px;height:18px;"
                        ></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

        <!-- RIWAYAT PEMESANAN PELANGGAN -->
        <section class="history-card" aria-labelledby="historyTitle">
            <div class="section-heading">
                <div>
                    <h2 class="section-title" id="historyTitle">Riwayat Pemesanan</h2>
                    <p class="history-subtitle">
                        Pantau pemesanan lapangan dan lihat apakah booking sudah disetujui penjaga.
                    </p>
                </div>

                <span class="history-count">
                    <i data-lucide="calendar-check" style="width:16px;height:16px;"></i>
                    {{ $bookingHistory->total() }} Pesanan
                </span>
            </div>

            @if ($bookingHistory->count() > 0)
                <div class="table-responsive">
                    <table class="table history-table">
                        <thead>
                            <tr>
                                <th>Kode / Lapangan</th>
                                <th>Tanggal & Jam</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookingHistory as $booking)
                                @php
                                    $statusLabel = 'Menunggu pembayaran';
                                    $statusClass = 'status-waiting';
                                    $statusDescription = 'Selesaikan pembayaran agar booking dapat diverifikasi penjaga.';

                                    if ($booking->status === 'confirmed') {
                                        $statusLabel = 'Disetujui';
                                        $statusClass = 'status-approved';
                                        $statusDescription = 'Booking sudah disetujui oleh penjaga.';
                                    } elseif ($booking->status === 'cancelled') {
                                        $statusLabel = 'Dibatalkan';
                                        $statusClass = 'status-cancelled';
                                        $statusDescription = 'Booking ini telah dibatalkan.';
                                    } elseif (!empty($booking->payment_method)) {
                                        $statusLabel = 'Menunggu verifikasi';
                                        $statusDescription = 'Pembayaran sudah dikirim dan sedang menunggu pemeriksaan penjaga.';
                                    }
                                @endphp

                                <tr>
                                    <td>
                                        <span class="booking-code">
                                            BKG-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="booking-detail">
                                            {{ $booking->court?->name ?? 'Lapangan' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y') }}
                                        <span class="booking-detail">
                                            {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}
                                            –
                                            {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}
                                            ({{ $booking->duration_hours }} jam)
                                        </span>
                                    </td>
                                    <td class="fw-bold">
                                        Rp{{ number_format((float) $booking->total_price, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="status-pill {{ $statusClass }}" title="{{ $statusDescription }}">
                                            {{ $statusLabel }}
                                        </span>
                                        <span class="booking-detail">{{ $statusDescription }}</span>
                                    </td>
                                    <td>
                                        @if ($booking->status === 'confirmed')
                                            <a href="{{ route('payment.receipt', $booking->id) }}" class="history-action">
                                                <i data-lucide="receipt" style="width:14px;height:14px;"></i>
                                                Invoice
                                            </a>
                                        @elseif ($booking->status === 'pending' && !empty($booking->payment_method))
                                            <a href="{{ route('payment.waiting', $booking->id) }}" class="history-action">
                                                Lihat status
                                            </a>
                                        @elseif ($booking->status === 'pending')
                                            <a href="{{ route('payment.show', $booking->id) }}" class="history-action">
                                                Bayar sekarang
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                    <small class="text-muted">
                        Menampilkan {{ $bookingHistory->firstItem() }}–{{ $bookingHistory->lastItem() }}
                        dari {{ $bookingHistory->total() }} pemesanan.
                    </small>
                    {{ $bookingHistory->links() }}
                </div>

                <div class="history-legend">
                    <span><span class="status-pill status-waiting">Menunggu pembayaran</span> Belum mengirim pembayaran</span>
                    <span><span class="status-pill status-waiting">Menunggu verifikasi</span> Menunggu persetujuan penjaga</span>
                    <span><span class="status-pill status-approved">Disetujui</span> Booking diterima</span>
                    <span><span class="status-pill status-cancelled">Dibatalkan</span> Booking dibatalkan</span>
                </div>
            @else
                <div class="history-empty">
                    <span class="history-empty-icon">
                        <i data-lucide="calendar-days" style="width:25px;height:25px;"></i>
                    </span>
                    <h3 class="h6 fw-bold mb-2">Belum Ada Riwayat Pemesanan</h3>
                    <p class="text-muted small mb-3">
                        Pemesanan yang kamu buat akan muncul di halaman ini.
                    </p>
                    <a href="{{ route('booking.index') }}" class="btn-edit text-decoration-none">
                        <i data-lucide="plus" style="width:17px;height:17px;"></i>
                        Booking Lapangan
                    </a>
                </div>
            @endif
        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const form = document.getElementById('profileForm');
        const inputs = form.querySelectorAll('input.form-control');
        const editButton = document.getElementById('editButton');
        const editActions = document.getElementById('editActions');
        const infoText = document.getElementById('infoText');

        function aktifkanEdit() {
            inputs.forEach(input => {
                input.disabled = false;
            });

            editButton.classList.add('hidden');
            editActions.classList.remove('hidden');

            infoText.textContent =
                'Silakan ubah informasi akunmu, lalu klik Simpan Perubahan.';

            document.getElementById('name').focus();
        }

        function batalkanEdit() {
            form.reset();

            inputs.forEach(input => {
                input.disabled = true;
            });

            editButton.classList.remove('hidden');
            editActions.classList.add('hidden');

            infoText.textContent =
                'Klik tombol Edit Profil untuk memperbarui informasi akunmu.';
        }

        lucide.createIcons();

        // Jika validasi Laravel gagal, form otomatis terbuka kembali
        @if ($errors->any())
            aktifkanEdit();
        @endif

        // Notifikasi ketika profil berhasil diperbarui
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Profil Berhasil Diperbarui!',
                text: @json(session('success')),
                confirmButtonColor: '#087f5b',
                confirmButtonText: 'Oke'
            });
        @endif
    </script>

</body>
</html>