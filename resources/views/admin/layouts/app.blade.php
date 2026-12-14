<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Nakula Padel Court')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --forest: #102b24;
            --gold: #c6a66b;
            --gold-light: #e7c98e;
            --white: #ffffff;
            --text: #26352e;
            --muted: #89928c;
            --border: #eaece7;
            --sidebar-width: 265px;
            --topbar-height: 85px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f7f8f5;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--forest);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
            transition: transform .3s ease;
        }

        .brand {
            padding: 0 12px 35px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .brand-logo-link {
            display: inline-flex;
            pointer-events: none;
        }

        .brand-logo {
            width: 190px;
            height: 75px;
            object-fit: contain;
            object-position: left center;
            display: block;
        }

        .menu-label {
            color: #80948a;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            margin: 32px 12px 14px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 15px;
            width: 100%;
            border-radius: 10px;
            text-decoration: none;
            color: #b7c3bc;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
            cursor: pointer;
        }

        .sidebar-menu a i {
            font-size: 17px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(198,166,107,.15);
            color: var(--gold-light);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 20px;
        }

        .sidebar-bottom a {
            color: #b7c3bc;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .sidebar-bottom a:hover {
            color: var(--gold-light);
        }

        .sidebar-bottom button {
            color: #b7c3bc !important;
            padding: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar-bottom button:hover {
            color: var(--gold-light) !important;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left .3s ease;
        }

        .topbar {
            height: var(--topbar-height);
            width: calc(100% - var(--sidebar-width));
            position: fixed;
            top: 0;
            right: 0;
            z-index: 900;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            transition: width .3s ease;
        }

        .topbar-title h5 {
            color: var(--forest);
            font-size: 19px;
            font-weight: 800;
            margin: 0;
        }

        .topbar-title p {
            color: var(--muted);
            font-size: 13px;
            margin: 5px 0 0;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--forest);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .profile-info h6 {
            color: var(--forest);
            font-size: 14px;
            font-weight: 800;
            margin: 0;
        }

        .profile-info span {
            color: var(--muted);
            font-size: 12px;
        }

        .page-content {
            padding-top: var(--topbar-height);
            min-height: 100vh;
        }

        .sidebar-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: var(--forest);
            font-size: 25px;
            padding: 5px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                visibility: hidden;
                pointer-events: none;
            }

            .sidebar.show {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                width: 100%;
                padding: 0 22px;
            }

            .sidebar-toggle {
                display: inline-flex;
                margin-right: 14px;
            }

            body.sidebar-closed .sidebar {
                pointer-events: none;
            }
        }

        @media (max-width: 576px) {
            .profile-info {
                display: none;
            }

            .topbar {
                padding: 0 16px;
            }

            .topbar-title h5 {
                font-size: 16px;
            }

            .topbar-title p {
                font-size: 11px;
            }

            .brand-logo {
                width: 170px;
                height: 65px;
            }

            .sidebar {
                width: 265px;
                padding: 25px 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="adminSidebar">
        <div class="brand">
            <div class="brand-logo-link">
                <img
                    src="{{ asset('storage/images/logo.png') }}"
                    alt="Nakula Padel Court"
                    class="brand-logo"
                >
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.profile.edit') }}"
               class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                <span>Profil</span>
            </a>

            <a href="{{ route('admin.lapangan.index') }}"
               class="{{ request()->routeIs('admin.lapangan.*') ? 'active' : '' }}">
                <i class="bi bi-columns-gap"></i>
                <span>Data Lapangan</span>
            </a>

            <a href="{{ route('admin.gallery.index') }}"
               class="{{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i>
                <span>Galeri</span>
            </a>

            <a href="{{ route('admin.pemesanan.index') }}"
               class="{{ request()->routeIs('admin.pemesanan.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>
                <span>Riwayat Booking</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}"
               class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="{{ route('home') }}">
                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn w-100 text-start d-flex align-items-center gap-3">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center">
                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup sidebar"
                    aria-expanded="false"
                >
                    <i class="bi bi-list"></i>
                </button>

                <div class="topbar-title">
                    <h5>@yield('page-title', 'Dashboard')</h5>
                    <p>@yield('page-description', 'Panel Administrasi Nakula Padel Court')</p>
                </div>
            </div>

            <div class="admin-profile">
                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="profile-info">
                    <h6>{{ Auth::user()->name ?? 'Administrator' }}</h6>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <div class="page-content">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.getElementById('sidebarToggle');
            const icon = toggle ? toggle.querySelector('i') : null;

            if (!sidebar || !toggle || !icon) {
                return;
            }

            function openSidebar() {
                sidebar.classList.add('show');
                toggle.setAttribute('aria-expanded', 'true');
                icon.className = 'bi bi-x-lg';
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                toggle.setAttribute('aria-expanded', 'false');
                icon.className = 'bi bi-list';
            }

            toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('show')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 991) {
                    closeSidebar();
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>