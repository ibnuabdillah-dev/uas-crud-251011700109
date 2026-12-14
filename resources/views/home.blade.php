@extends('layouts.app')
@section('title', ($profile?->nama_perusahaan ?? 'Nakula Padel Court') . ' | Temukan Lapangan')

@push('styles')
<style>
    .hero {
        min-height: 650px;
        display: flex;
        align-items: center;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        background:
            linear-gradient(90deg, rgba(8, 29, 23, .94) 0%, rgba(8, 29, 23, .72) 48%, rgba(8, 29, 23, .15) 100%),
            url('{{ asset('storage/images/dashboard.jpeg') }}') center/cover no-repeat;
    }

    .hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 130px;
        background: linear-gradient(
            to bottom,
            rgba(8, 29, 23, 0) 0%,
            rgba(8, 29, 23, .35) 35%,
            rgba(8, 29, 23, .75) 70%,
            var(--cream) 100%
        );
        pointer-events: none;
    }

    .hero-content {
        max-width: 750px;
        padding: 55px 0 70px;
        animation: homeFadeUp .9s ease both;
    }

    .hero-label,
    .section-label {
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .hero-label {
        color: var(--gold-light);
        letter-spacing: 4px;
        margin-bottom: 18px;
    }

    .hero-title {
        color: white;
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 25px;
    }

    .hero-title span {
        display: block;
        color: var(--gold-light);
        font-style: italic;
    }

    .hero-description {
        max-width: 600px;
        color: rgba(255, 255, 255, .9);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 35px;
    }

    .btn-gold,
    .btn-gold:focus,
    .btn-gold:active {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 14px 32px;
        border: 1px solid var(--gold) !important;
        border-radius: 50px;
        background: linear-gradient(135deg, #e7c98e, #c6a66b) !important;
        color: #102b24 !important;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .3px;
        text-decoration: none !important;
        box-shadow: 0 5px 18px rgba(198, 166, 107, .2);
        transition: all .3s ease;
    }

    .btn-gold:hover {
        background: var(--forest) !important;
        color: var(--gold-light) !important;
        border-color: var(--gold-light) !important;
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(198, 166, 107, .3);
    }

    .btn-gold:active {
        transform: translateY(-1px) scale(.97);
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
    }

    .stats-section {
        padding: 35px 0;
        background: var(--forest);
        border-top: 1px solid rgba(198, 166, 107, .25);
    }

    .stat-item {
        text-align: center;
        border: 1px solid transparent;
        border-right: 1px solid rgba(255, 255, 255, .15);
        border-radius: 12px;
        padding: 15px 10px;
        transition: all .3s ease;
    }

    .stat-item:last-child {
        border-right: none;
    }

    .stat-item:hover {
        background: var(--gold);
        border-color: var(--gold-light);
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
    }

    .stat-number {
        color: var(--gold);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 35px;
        font-weight: 600;
        transition: color .3s ease;
    }

    .stat-label {
        color: rgba(255, 255, 255, .65);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 5px;
        transition: color .3s ease;
    }

    .stat-item:hover .stat-number,
    .stat-item:hover .stat-label {
        color: var(--forest);
    }

    .about-section {
        padding: 110px 0;
        background: var(--cream);
    }

    .about-image-frame {
        position: relative;
        padding: 0 25px 25px 0;
        border-radius: 20px;
        transition: all .35s ease;
    }

    .about-image-frame::after {
        content: '';
        position: absolute;
        width: 75%;
        height: 75%;
        right: 0;
        bottom: 0;
        border: 2px solid var(--gold);
        border-radius: 20px;
        z-index: 0;
        transition: all .35s ease;
    }

    .about-image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 480px;
        object-fit: cover;
        border-radius: 20px;
        transition: all .4s ease;
    }

    .about-image-frame:hover::after {
        border-color: var(--forest);
        transform: translate(5px, 5px);
    }

    .about-image-frame:hover .about-image {
        transform: scale(.98);
        box-shadow: 0 15px 35px rgba(16, 43, 36, .2);
    }

    .about-content {
        padding-left: 35px;
    }

    .section-label {
        color: #ad8b4e;
        letter-spacing: 3px;
    }

    .section-title {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 600;
        line-height: 1.35;
    }

    .about-description {
        color: #737c75;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 16px;
        line-height: 2;
        margin: 25px 0;
    }

    .courts-section {
        padding: 100px 0;
        background: #fff;
    }

    .courts-section .text-secondary {
        color: #737c75 !important;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        line-height: 1.8;
    }

    .court-card {
        height: 100%;
        overflow: hidden;
        background: white;
        border: 1px solid #e9e6dd;
        border-radius: 22px;
        transition: all .35s ease;
        animation: homeFadeUp .7s ease both;
    }

    .court-card:hover {
        background: var(--forest);
        border-color: var(--gold);
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(16, 43, 36, .2);
    }

    .court-image {
        width: 100%;
        height: 255px;
        object-fit: cover;
        background: #e8e8e8;
        transition: transform .5s ease;
    }

    .court-card:hover .court-image {
        transform: scale(1.04);
    }

    .court-card-body {
        padding: 27px;
        transition: all .3s ease;
    }

    .court-type {
        color: #ad8b4e;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
        transition: color .3s ease;
    }

    .court-name {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 25px;
        font-weight: 600;
        line-height: 1.4;
        margin: 0 0 14px;
        transition: color .3s ease;
    }

    .court-location {
        min-height: 50px;
        color: #858d87;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 10px;
        transition: color .3s ease;
    }

    .court-price {
        color: #ad8b4e;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 12px;
        transition: color .3s ease;
    }

    .court-price span {
        color: #858d87;
        font-size: 13px;
        font-weight: 400;
        transition: color .3s ease;
    }

    .court-card:hover .court-type {
        color: var(--gold-light);
    }

    .court-card:hover .court-name {
        color: white;
    }

    .court-card:hover .court-location {
        color: rgba(255, 255, 255, .75);
    }

    .court-card:hover .court-price {
        color: var(--gold-light);
    }

    .court-card:hover .court-price span {
        color: rgba(255, 255, 255, .7);
    }

    .court-link {
        display: inline-block;
        color: var(--forest);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-decoration: none;
        text-transform: uppercase;
        border-bottom: 1px solid var(--gold);
        padding-bottom: 7px;
        margin-top: 10px;
        transition: all .3s ease;
    }

    .court-link:hover {
        color: #ad8b4e;
        padding-right: 5px;
    }

    .court-card:hover .court-link {
        color: var(--gold-light);
        border-color: var(--gold-light);
    }

    .empty-courts {
        padding: 65px 25px;
        background: var(--cream);
        border: 1px solid transparent;
        border-radius: 22px;
        text-align: center;
        transition: all .35s ease;
    }

    .empty-courts:hover {
        background: var(--forest);
        border-color: var(--gold);
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(16, 43, 36, .15);
    }

    .empty-courts .section-title,
    .empty-courts p {
        transition: color .3s ease;
    }

    .empty-courts:hover .section-title {
        color: white;
    }

    .empty-courts:hover p {
        color: rgba(255, 255, 255, .8) !important;
    }

    .home-reveal {
        opacity: 0;
        transform: translateY(30px);
        animation: homeFadeUp .8s ease forwards;
    }

    .home-reveal-delay {
        animation-delay: .2s;
    }

    .home-reveal-delay-2 {
        animation-delay: .4s;
    }

    @keyframes homeFadeUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }

        .home-reveal {
            opacity: 1;
            transform: none;
        }
    }

    @media (max-width: 767px) {
        .hero {
            min-height: 570px;
        }

        .hero::after {
            height: 100px;
        }

        .hero-content {
            padding: 80px 0;
        }

        .hero-label {
            font-size: 10px;
            letter-spacing: 3px;
        }

        .hero-title {
            font-size: 36px;
        }

        .hero-description {
            font-size: 14px;
        }

        .hero-actions .btn-gold {
            width: auto;
            padding: 13px 25px;
            text-align: center;
        }

        .stat-item {
            border-right: none;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 30px;
        }

        .stat-label {
            font-size: 10px;
            letter-spacing: 1px;
        }

        .about-section,
        .courts-section {
            padding: 70px 0;
        }

        .about-image {
            height: 320px;
        }

        .about-content {
            padding: 25px 0 0;
        }

        .section-title {
            font-size: 32px;
        }

        .about-description {
            font-size: 14px;
        }

        .court-image {
            height: 230px;
        }

        .court-card-body {
            padding: 23px;
        }

        .court-name {
            font-size: 23px;
        }
    }
</style>
@endpush

@section('content')

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-label">TEMAN OLAHRAGA TERBAIK</div>

            <h1 class="hero-title">
                Temukan Tempat Bermainmu.
                <span>Nikmati Setiap Permainanmu.</span>
            </h1>

            <p class="hero-description">
                Temukan berbagai pilihan lapangan padel terbaik untuk pengalaman bermain yang lebih menyenangkan. Jelajahi lokasi, kenali fasilitas, dan pilih lapangan yang sesuai untukmu.
            </p>

            <div class="hero-actions">
                <a href="{{ route('lapangan.index') }}" class="btn btn-gold">
                    Jelajahi Lapangan Terbaik Kami
                </a>
            </div>
        </div>
    </div>
</section>

<section class="about-section" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 home-reveal">
                <div class="about-image-frame">
                    <img
                        src="{{ $profile?->foto ? asset('storage/' . $profile->foto) : 'https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=1000&q=85' }}"
                        alt="{{ $profile?->nama_perusahaan ?? 'Lapangan olahraga' }}"
                        class="about-image"
                    >
                </div>
            </div>

            <div class="col-lg-6 home-reveal home-reveal-delay">
                <div class="about-content">
                    <div class="section-label">
                        Tentang {{ $profile?->nama_perusahaan ?? 'Nakula' }}
                    </div>

                    <h2 class="section-title mt-3">
                        Lebih dari Sekadar Tempat Bermain.
                    </h2>

                    <p class="about-description">
                        {{ $profile?->deskripsi ?? 'Nakula Padel Court hadir sebagai platform direktori untuk membantu para pecinta padel menemukan berbagai pilihan lapangan. Kami menyediakan informasi mengenai nama, jenis, lokasi, gambar, dan kondisi lapangan dalam satu tempat yang mudah diakses.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="courts-section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3 home-reveal">
            <div>
                <div class="section-label">Koleksi Lapangan</div>

                <h2 class="section-title mt-3">
                    Jelajahi Lapangan Pilihan
                </h2>

                <p class="text-secondary mt-2 mb-0">
                    Temukan pilihan lapangan padel untuk permainan berikutnya.
                </p>
            </div>

            <a href="{{ route('lapangan.index') }}" class="btn btn-gold">
                Lihat Semua Lapangan
            </a>
        </div>

        <div class="row g-4">
            @forelse ($lapangans as $lapangan)
                <div class="col-md-6 col-lg-4">
                    <div class="court-card">
                        @if ($lapangan->gambar)
                            <img
                                src="{{ asset('storage/' . $lapangan->gambar) }}"
                                alt="{{ $lapangan->nama_lapangan }}"
                                class="court-image"
                            >
                        @else
                            <div class="court-image d-flex align-items-center justify-content-center">
                                <span class="text-secondary">
                                    Gambar Belum Tersedia
                                </span>
                            </div>
                        @endif

                        <div class="court-card-body">
                            <div class="court-type">
                                {{ $lapangan->jenis }}
                            </div>

                            <h3 class="court-name">
                                {{ $lapangan->nama_lapangan }}
                            </h3>

                            <p class="court-location">
                                {{ $lapangan->lokasi }}
                            </p>

                            <p class="court-price">
                                Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                                <span>/ jam</span>
                            </p>

                            <a
                                href="{{ route('lapangan.detail', $lapangan->id) }}"
                                class="court-link"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-courts">
                        <h3 class="section-title mb-3">
                            Segera Hadir
                        </h3>

                        <p class="text-secondary mb-0">
                            Koleksi lapangan Nakula akan segera hadir.
                            Nantikan informasi selengkapnya.
                        </p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection