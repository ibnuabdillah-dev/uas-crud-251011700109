<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Nakula Padel Court</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --forest: #102b24;
            --forest-light: #1c4035;
            --gold: #c6a66b;
            --gold-light: #e7c98e;
            --cream: #f5f2e9;
            --white: #ffffff;
            --text: #26352f;
            --muted: #89938d;
            --sidebar-width: 260px;
        }

        * {
            font-family: 'DM Sans', sans-serif;
        }

        body {
            background: #f4f5f1;
            color: var(--text);
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--forest);
            color: var(--white);
            padding: 28px 20px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            padding: 5px 12px 30px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand h4 {
            font-family: 'Playfair Display', serif;
            color: var(--gold-light);
            letter-spacing: 1px;
            margin: 0;
            font-size: 25px;
        }

        .brand span {
            color: rgba(255,255,255,.6);
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .menu-label {
            color: rgba(255,255,255,.4);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            margin: 30px 12px 12px;
            text-transform: uppercase;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,.7);
            padding: 12px 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s ease;
            text-decoration: none;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--gold-light);
            background: rgba(198,166,107,.13);
        }

        .sidebar .nav-link i {
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 18px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 78px;
            background: var(--white);
            border-bottom: 1px solid #eceee9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
        }

        .topbar h6 {
            margin: 0;
            font-weight: 700;
            color: var(--forest);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: var(--forest);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
            color: var(--forest);
        }

        .profile-info span {
            display: block;
            font-size: 10px;
            color: var(--muted);
        }

        .page-content {
            padding: 35px 38px;
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--forest);
            font-size: 28px;
            margin-bottom: 6px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
                align-items: center;
            }

            .brand {
                padding: 5px 0 25px;
                text-align: center;
            }

            .brand h4 {
                font-size: 17px;
            }

            .brand span,
            .menu-label,
            .sidebar .nav-link span,
            .sidebar-bottom .nav-link span {
                display: none;
            }

            .sidebar .nav-link {
                justify-content: center;
                width: 48px;
                padding: 13px 0;
            }

            .main-content {
                margin-left: 75px;
            }

            .topbar {
                padding: 0 18px;
            }

            .profile-info {
                display: none;
            }

            .page-content {
                padding: 25px 18px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar">
        <div class="brand">
            <h4>NAKULA</h4>
            <span>Padel Court</span>
        </div>

        <div class="menu-label">Main Menu</div>

        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.lapangan.index') }}" class="nav-link {{ request()->routeIs('admin.lapangan.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                <span>Data Lapangan</span>
            </a>
        </nav>

        <div class="menu-label">Website</div>

        <nav>
            <a href="{{ route('home') }}" target="_blank" class="nav-link">
                <i class="bi bi-globe"></i>
                <span>Lihat Website</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h6>@yield('topbar-title', 'Admin Panel')</h6>

            <div class="admin-profile">
                <div class="profile-avatar">A</div>
                <div class="profile-info">
                    <strong>{{ Auth::user()->name ?? 'Administrator' }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </header>

        <section class="page-content">
            @yield('content')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>