
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Penjaga') | Martana Futsal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7f6;
            color: #172b25;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: linear-gradient(180deg, #064e3b, #003f32);
            color: white;
            padding: 24px 17px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 9px 32px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            background: #ffffff;
            color: #08764f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand-subtitle {
            color: #a7f3d0;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.3px;
            margin-top: 3px;
        }

        .menu-label {
            color: #a7cfc0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            padding: 0 12px 12px;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 12px;
            border-radius: 9px;
            color: #e0f2e9;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
        }

        .menu-item i {
            font-size: 17px;
            width: 19px;
            text-align: center;
        }

        .menu-item:hover {
            background: rgba(255,255,255,.10);
            color: white;
        }

        .menu-item.active {
            background: #16835e;
            color: white;
            font-weight: 700;
        }

        /* SIDEBAR PROFILE */
        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 18px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 7px 16px;
        }

        .profile-icon {
            width: 37px;
            height: 37px;
            background: #d1fae5;
            color: #065f46;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-email {
            font-size: 10px;
            color: #a7f3d0;
            margin-top: 3px;
            overflow-wrap: anywhere;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            color: #fce7e7;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 9px;
            font-family: inherit;
            font-size: 13px;
            cursor: pointer;
            text-align: left;
            border-radius: 8px;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.10);
        }

        /* CUSTOM CONFIRMATION DIALOG */
        .martana-confirm-overlay {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10, 25, 19, .62);
            backdrop-filter: blur(3px);
        }
        .martana-confirm-overlay.is-open { display: flex; }
        .martana-confirm-dialog {
            width: min(420px, 100%);
            padding: 26px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(0,0,0,.24);
            text-align: center;
            animation: martanaDialogIn .18s ease-out;
        }
        .martana-confirm-icon {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #fff1e6;
            color: #c66a19;
            font-size: 25px;
        }
        .martana-confirm-dialog h3 { color: #183f32; font-size: 19px; margin-bottom: 8px; }
        .martana-confirm-dialog p { color: #64748b; font-size: 13px; line-height: 1.6; margin-bottom: 22px; }
        .martana-confirm-actions { display: flex; justify-content: center; gap: 10px; }
        .martana-confirm-actions button {
            min-width: 112px; border: 0; border-radius: 9px; padding: 11px 15px;
            font: inherit; font-size: 13px; font-weight: 700; cursor: pointer;
        }
        .martana-confirm-cancel { background: #eef3ef; color: #42534a; }
        .martana-confirm-accept { background: #08764f; color: #fff; }
        .martana-confirm-accept.is-danger { background: #b33c35; }
        @keyframes martanaDialogIn {
            from { opacity: 0; transform: translateY(8px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #e9eeeb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .topbar-title {
            font-size: 13px;
            font-weight: 700;
        }

        .topbar-subtitle {
            font-size: 11px;
            color: #84918b;
            margin-top: 4px;
        }

        .topbar-date {
            background: #fff;
            border: 1px solid #e5eae7;
            border-radius: 9px;
            padding: 9px 13px;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 11px;
            font-weight: 600;
            color: #33463e;
        }

        .topbar-date i {
            font-size: 16px;
            color: #08764f;
        }

        .content {
            padding: 30px 32px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            color: #111f19;
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 13px;
            color: #64748b;
        }

        /* CUSTOM CONFIRMATION DIALOG */
        .martana-confirm-overlay {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10, 25, 19, .62);
            backdrop-filter: blur(3px);
        }

        .martana-confirm-overlay.is-open { display: flex; }

        .martana-confirm-dialog {
            width: min(420px, 100%);
            padding: 26px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(0,0,0,.24);
            text-align: center;
            animation: martanaDialogIn .18s ease-out;
        }

        .martana-confirm-icon {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: #fff1e6;
            color: #c66a19;
            font-size: 25px;
        }

        .martana-confirm-dialog h3 {
            color: #183f32;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .martana-confirm-dialog p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .martana-confirm-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .martana-confirm-actions button {
            min-width: 112px;
            border: 0;
            border-radius: 9px;
            padding: 11px 15px;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .martana-confirm-cancel { background: #eef3ef; color: #42534a; }
        .martana-confirm-accept { background: #08764f; color: #fff; }
        .martana-confirm-accept.is-danger { background: #b33c35; }

        @keyframes martanaDialogIn {
            from { opacity: 0; transform: translateY(8px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
            }

            .content {
                padding: 25px 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 68px;
                padding: 20px 9px;
            }

            .brand {
                justify-content: center;
                padding: 5px 0 30px;
            }

            .brand-text,
            .menu-label,
            .menu-item span,
            .profile-text,
            .logout-text {
                display: none;
            }

            .menu-item {
                justify-content: center;
                padding: 13px 5px;
            }

            .menu-item i {
                font-size: 19px;
            }

            .profile {
                justify-content: center;
                padding: 0 0 15px;
            }

            .main {
                margin-left: 68px;
            }

            .topbar {
                padding: 0 13px;
            }

            .topbar-date {
                font-size: 9px;
                padding: 8px;
            }

            .content {
                padding: 22px 13px;
            }

            .page-heading h1 {
                font-size: 21px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @php
        $penjaga = auth('admin')->user();
    @endphp

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        {{-- BRAND --}}
        <div class="brand">

            <div class="brand-logo">
                <img src="{{ asset('images/martana-logo.png') }}" alt="Logo Martana">
            </div>

            <div class="brand-text">
                <div class="brand-name">MARTANA</div>
                <div class="brand-subtitle">FUTSAL</div>
            </div>

        </div>

        <div class="menu-label">MENU UTAMA</div>

        {{-- MENU NAVIGASI --}}
        <nav class="menu-list">

            {{-- DASHBOARD --}}
            <a href="{{ route('penjaga.dashboard') }}"
               class="menu-item {{ request()->routeIs('penjaga.dashboard') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>

            </a>


            {{-- PRESENSI --}}
            <a href="{{ route('penjaga.presensi') }}"
               class="menu-item {{ request()->routeIs('penjaga.presensi*') ? 'active' : '' }}">

                <i class="bi bi-calendar-plus"></i>
                <span>Presensi</span>

            </a>


            {{-- BOOKING --}}
            <a href="{{ route('penjaga.booking') }}"
               class="menu-item {{ request()->routeIs('penjaga.booking*') ? 'active' : '' }}">

                <i class="bi bi-calendar-event"></i>
                <span>Booking</span>

            </a>


            {{-- KELOLA LAPANGAN --}}
            <a href="{{ route('penjaga.lapangan.index') }}"
               class="menu-item {{ request()->routeIs('penjaga.lapangan*') ? 'active' : '' }}">

                <i class="bi bi-dribbble"></i>
                <span>Kelola Lapangan</span>

            </a>


            {{-- TRANSAKSI --}}
            <a href="{{ route('penjaga.transaksi') }}"
               class="menu-item {{ request()->routeIs('penjaga.transaksi*') ? 'active' : '' }}">

                <i class="bi bi-wallet2"></i>
                <span>Transaksi</span>

            </a>


            {{-- KELOLA AKUN --}}
            <a href="{{ route('penjaga.kelola-akun') }}"
               class="menu-item {{ request()->routeIs('penjaga.kelola-akun*') ? 'active' : '' }}">

                <i class="bi bi-people"></i>
                <span>Kelola Akun</span>

            </a>

        </nav>


        {{-- PROFILE DAN LOGOUT --}}
        <div class="sidebar-bottom">

            <div class="profile">

                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="profile-text">

                    <div class="profile-name">
                        {{ $penjaga->name ?? 'Penjaga' }}
                    </div>

                    <div class="profile-email">
                        {{ $penjaga->email ?? 'petugas@martana.id' }}
                    </div>

                </div>

            </div>


            {{-- LOGOUT ADMIN --}}
            <form action="{{ route('admin.logout') }}" method="POST">

                @csrf

                <button type="submit" class="logout-button" data-confirm="logout" data-confirm-title="Keluar dari akun?" data-confirm-message="Kamu akan keluar dari panel penjaga. Lanjutkan?" data-confirm-label="Ya, logout">

                    <i class="bi bi-box-arrow-left"></i>
                    <span class="logout-text">Logout</span>

                </button>

            </form>

        </div>

    </aside>


    {{-- KONTEN UTAMA --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div>

                <div class="topbar-title">
                    Panel Penjaga
                </div>

                <div class="topbar-subtitle">
                    Sistem Informasi Pengelolaan Lapangan Futsal Martana
                </div>

            </div>

            <div class="topbar-date">

                <i class="bi bi-calendar3"></i>

                <span>
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>

            </div>

        </header>


        {{-- CONTENT --}}
        <section class="content">

            <div class="page-heading">

                <h1>
                    @yield('page-title', 'Dashboard Penjaga')
                </h1>

                <p>
                    @yield('page-description', 'Kelola operasional lapangan Martana Futsal.')
                </p>

            </div>

            @yield('content')

        </section>

    </main>



    {{-- CUSTOM DIALOG KONFIRMASI --}}
    <div id="martanaConfirm" class="martana-confirm-overlay" aria-hidden="true">
        <div class="martana-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="martanaConfirmTitle">
            <div class="martana-confirm-icon"><i class="bi bi-exclamation-circle"></i></div>
            <h3 id="martanaConfirmTitle">Konfirmasi tindakan</h3>
            <p id="martanaConfirmMessage">Apakah kamu yakin ingin melanjutkan?</p>
            <div class="martana-confirm-actions">
                <button type="button" class="martana-confirm-cancel" id="martanaConfirmCancel">Batal</button>
                <button type="button" class="martana-confirm-accept" id="martanaConfirmAccept">Ya, lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
    (() => {
        const overlay = document.getElementById('martanaConfirm');
        if (!overlay) return;

        const title = document.getElementById('martanaConfirmTitle');
        const message = document.getElementById('martanaConfirmMessage');
        const accept = document.getElementById('martanaConfirmAccept');
        const cancel = document.getElementById('martanaConfirmCancel');
        let skipNextSubmit = false;
        let pendingForm = null;
        let previousFocus = null;

        const closeDialog = () => {
            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
            pendingForm = null;
            if (previousFocus) previousFocus.focus();
        };

        const openDialog = (form, trigger) => {
            pendingForm = form;
            previousFocus = trigger;
            const source = trigger || form;
            title.textContent = source.dataset.confirmTitle || 'Konfirmasi tindakan';
            message.textContent = source.dataset.confirmMessage || 'Apakah kamu yakin ingin melanjutkan?';
            accept.textContent = source.dataset.confirmLabel || 'Ya, lanjutkan';
            accept.classList.toggle('is-danger', source.dataset.confirm === 'delete' || source.dataset.confirm === 'logout');
            overlay.classList.add('is-open');
            overlay.setAttribute('aria-hidden', 'false');
            accept.focus();
        };

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-confirm]');
            if (!trigger) return;

            const form = trigger.closest('form');
            if (!form) return;

            event.preventDefault();
            openDialog(form, trigger);
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;

            if (skipNextSubmit) {
                skipNextSubmit = false;
                return;
            }

            const submitter = event.submitter;
            const trigger = submitter && submitter.matches('[data-confirm]')
                ? submitter
                : form.querySelector('[data-confirm]');
            const needsConfirmation = form.dataset.confirm || trigger;
            if (!needsConfirmation || form.dataset.confirmed === 'true') return;

            event.preventDefault();
            openDialog(form, trigger || form);
        }, true);

        accept.addEventListener('click', () => {
            if (!pendingForm) return;
            const form = pendingForm;
            const trigger = previousFocus;
            const submitter = trigger instanceof HTMLElement && trigger.form === form
                ? trigger
                : undefined;

            form.dataset.confirmed = 'true';
            skipNextSubmit = true;
            closeDialog();

            if (submitter) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
        });

        cancel.addEventListener('click', closeDialog);
        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) closeDialog();
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && overlay.classList.contains('is-open')) closeDialog();
        });
    })();
    </script>

    @stack('scripts')

</body>
</html>