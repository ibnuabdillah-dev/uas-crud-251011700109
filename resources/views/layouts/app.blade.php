
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Nakula Padel Court')</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @stack('styles')

    <style>
        :root {
            --forest: #102b24;
            --forest-light: #1c4035;
            --gold: #c6a66b;
            --gold-light: #e7c98e;
            --cream: #f5f2e9;
            --white: #ffffff;
            --text: #26352e;
            --muted: #89928c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: var(--white);
        }

        .navbar {
            background: var(--forest);
            padding: 18px 0;
            position: relative;
            z-index: 1000;
            box-shadow: 0 8px 22px rgba(0, 0, 0, .18);
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            transition: .3s ease;
        }

        .navbar-logo {
            height: 55px;
            width: auto;
            max-width: 190px;
            object-fit: contain;
            display: block;
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            filter: drop-shadow(0 0 8px rgba(231, 201, 142, .35));
        }

        .navbar-toggler {
            padding: 5px 8px;
            border: 1px solid rgba(255, 255, 255, .45) !important;
            border-radius: 8px;
            box-shadow: none !important;
            outline: none !important;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, .15) !important;
        }

        .navbar-toggler-icon {
            width: 21px;
            height: 21px;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        .navbar-nav {
            gap: 15px;
        }

        .navbar-nav .nav-link {
            color: #d1d9d3;
            font-size: 15px;
            font-weight: 600;
            padding: 10px 12px !important;
            position: relative;
            transition: all .3s ease;
        }

        .navbar-nav .nav-link::after {
            display: none;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--gold-light);
            transform: translateY(-2px);
            text-shadow:
                0 0 7px rgba(231, 201, 142, .45),
                0 0 16px rgba(231, 201, 142, .2);
        }

        .btn-booking {
            background: var(--gold);
            color: var(--forest);
            border: 1px solid rgba(231, 201, 142, .65);
            border-radius: 30px;
            padding: 11px 22px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .5px;
            text-decoration: none;
            display: inline-block;
            transition: all .3s ease;
            box-shadow: 0 3px 12px rgba(198, 166, 107, .12);
        }

        .btn-booking:hover {
            background: var(--gold-light);
            color: var(--forest);
            border-color: var(--gold-light);
            transform: translateY(-3px);
            box-shadow:
                0 5px 18px rgba(198, 166, 107, .28),
                0 0 18px rgba(198, 166, 107, .15);
        }

        main {
            min-height: 60vh;
        }

        .footer {
            background: var(--forest);
            padding: 75px 0 25px;
            color: var(--white);
        }

        .footer-logo-link {
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            transition: all .35s ease;
        }

        .footer-logo {
            width: 190px;
            height: 75px;
            object-fit: contain;
            object-position: left center;
            display: block;
            transition: all .35s ease;
        }

        .footer-logo-link:hover {
            transform: translateY(-3px);
            filter: drop-shadow(0 0 10px rgba(231, 201, 142, .3));
        }

        .footer-logo-link:hover .footer-logo {
            transform: scale(1.04);
        }

        .footer-description {
            color: #a9b6ad;
            font-size: 13px;
            line-height: 1.9;
            max-width: 330px;
        }

        .footer-title {
            color: var(--gold-light);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: #b7c3bc;
            text-decoration: none;
            font-size: 13px;
            transition: .25s ease;
        }

        .footer-links a:hover {
            color: var(--gold-light);
            padding-left: 5px;
        }

        .footer-contact {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-bottom: 18px;
            color: #b7c3bc;
            font-size: 13px;
            line-height: 1.7;
        }

        .footer-contact i {
            color: var(--gold);
            font-size: 15px;
            margin-top: 3px;
            width: 18px;
        }

        .footer-contact a {
            color: #b7c3bc;
            text-decoration: none;
            transition: .25s ease;
        }

        .footer-contact a:hover {
            color: var(--gold-light);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            margin-top: 55px;
            padding-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .footer-bottom p {
            color: #80948a;
            font-size: 11px;
            margin: 0;
        }

        @media(max-width: 991px) {
            .navbar-nav {
                padding: 20px 0;
                gap: 5px;
            }

            .navbar-nav .nav-link {
                padding: 10px 0 !important;
                display: inline-block;
            }

            .navbar-nav .nav-link:hover,
            .navbar-nav .nav-link.active {
                transform: translateX(4px);
            }

            .navbar-nav .nav-item.ms-lg-3 {
                margin-top: 12px;
            }

            .footer {
                padding-top: 55px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media(max-width: 767px) {
            .footer .row {
                row-gap: 35px;
            }

            .navbar-logo {
                height: 48px;
                max-width: 160px;
            }

            .footer-logo {
                width: 165px;
                height: 65px;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('storage/images/logo.png') }}" alt="Nakula Padel Court" class="navbar-logo">
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lapangan.*') ? 'active' : '' }}" href="{{ route('lapangan.index') }}">Lapangan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="{{ route('lapangan.index') }}" class="btn-booking">BOOKING SEKARANG</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="footer-logo-link">
                    <img
                        src="{{ asset('storage/images/logo.png') }}"
                        alt="Nakula Padel Court"
                        class="footer-logo"
                    >
                </a>

                <p class="footer-description">
                    Nikmati pengalaman bermain padel dengan fasilitas lapangan terbaik dan suasana yang nyaman.
                    Jadikan setiap permainan sebagai momen yang menyenangkan bersama Nakula Padel Court.
                </p>
            </div>

            <div class="col-lg-2 offset-lg-1 col-md-6">
                <h5 class="footer-title">Navigasi</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('lapangan.index') }}">Lapangan</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('galeri') }}">Galeri</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="col-lg-3 offset-lg-2 col-md-6">
                <h5 class="footer-title">Hubungi Kami</h5>

                <div class="footer-contact">
                    <i class="fas fa-map-marker-alt"></i>
                    <a href="https://maps.app.goo.gl/RgV9GYRTR3X74sLT6" target="_blank">
                        Bintaro Sektor 9
                    </a>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:info@nakulapadel.com">
                        info@nakulapadel.com
                    </a>
                </div>

                <div class="footer-contact">
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel:+6282189940784">
                        +62 821 - 8994 - 0784
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} Nakula Padel Court. All Rights Reserved.</p>
            <p>Designed with passion for the game.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>