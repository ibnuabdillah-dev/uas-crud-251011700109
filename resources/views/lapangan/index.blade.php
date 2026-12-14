@extends('layouts.app')
@section('title', 'Daftar Lapangan | Nakula Padel Court')

@push('styles')
<style>
    .catalog-hero,
    .catalog-content {
        font-family: 'DM Sans', sans-serif !important;
    }

    .catalog-hero {
        min-height: 326px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        isolation: isolate;
        background: linear-gradient(135deg, #102b24, #0b251e);
        text-align: center;
    }

    .catalog-hero::before,
    .catalog-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(231, 201, 142, .13);
        border-radius: 50%;
        pointer-events: none;
    }

    .catalog-hero::before {
        top: -210px;
        left: -95px;
    }

    .catalog-hero::after {
        right: -95px;
        bottom: -225px;
    }

    .catalog-hero-content {
        width: 100%;
        max-width: 850px;
        padding: 65px 20px;
        margin: 0 auto;
        animation: catalogFadeUp .9s ease both;
    }

    .catalog-hero-eyebrow {
        display: inline-block;
        color: var(--gold-light);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .catalog-hero h1 {
        color: var(--white);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(38px, 5vw, 55px);
        font-weight: 600;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .catalog-hero h1 span {
        color: var(--gold-light);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-style: italic;
    }

    .catalog-hero p {
        color: rgba(255, 255, 255, .75);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        line-height: 1.9;
        max-width: 650px;
        margin: 0 auto;
    }

    .catalog-content {
        background: var(--cream);
        padding: 65px 0 100px;
        min-height: 600px;
    }

    .catalog-heading {
        max-width: 760px;
        margin-bottom: 42px;
        animation: catalogFadeUp .9s ease both;
    }

    .catalog-eyebrow {
        color: #ad8b4e;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 13px;
    }

    .catalog-title {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(36px, 4vw, 49px);
        font-weight: 600;
        margin-bottom: 16px;
    }

    .catalog-description {
        color: #737c75;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 16px;
        line-height: 1.9;
        margin-bottom: 0;
    }

    .catalog-meta {
        margin-top: 22px;
        padding-bottom: 16px;
        border-bottom: 1px solid #dedbd1;
    }

    .catalog-count {
        color: #737c75;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        margin: 0;
    }

    .catalog-count strong {
        color: var(--forest);
    }

    .catalog-card {
        height: 100%;
        background: #fff;
        border: 1px solid #e9e6dd;
        border-radius: 20px;
        overflow: hidden;
        transition: background .35s ease, border-color .35s ease, transform .35s ease, box-shadow .35s ease;
        animation: catalogFadeUp .8s ease both;
    }

    .row > div:nth-child(2) .catalog-card {
        animation-delay: .1s;
    }

    .row > div:nth-child(3) .catalog-card {
        animation-delay: .2s;
    }

    .row > div:nth-child(4) .catalog-card {
        animation-delay: .3s;
    }

    .row > div:nth-child(5) .catalog-card {
        animation-delay: .4s;
    }

    .row > div:nth-child(6) .catalog-card {
        animation-delay: .5s;
    }

    .catalog-card:hover {
        background: var(--forest);
        border-color: var(--gold);
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(16, 43, 36, .2);
    }

    .catalog-image-wrapper {
        height: 255px;
        position: relative;
        overflow: hidden;
        background: #e9e8e1;
    }

    .catalog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .catalog-card:hover .catalog-image {
        transform: scale(1.07);
    }

    .catalog-no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #858d87;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        background: #e9e8e1;
        transition: all .3s ease;
    }

    .catalog-card:hover .catalog-no-image {
        background: #d9d8cf;
        color: var(--forest);
    }

    .catalog-image-label {
        position: absolute;
        top: 17px;
        left: 17px;
        padding: 9px 15px;
        background: rgba(16, 43, 36, .92);
        color: #fff;
        border-radius: 30px;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
    }

    .catalog-card-body {
        padding: 27px;
        transition: all .35s ease;
    }

    .catalog-type {
        color: #ad8b4e;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
        transition: color .3s ease;
    }

    .catalog-name {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 25px;
        font-weight: 600;
        line-height: 1.4;
        margin-bottom: 12px;
        transition: color .3s ease;
    }

    .catalog-description-card {
        color: #777f79;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 19px;
        min-height: 50px;
        transition: color .3s ease;
    }

    .catalog-location {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #737c75;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 18px;
        transition: color .3s ease;
    }

    .catalog-location svg {
        flex-shrink: 0;
        margin-top: 3px;
        color: #ad8b4e;
        transition: color .3s ease;
    }

    .catalog-price {
        display: flex;
        align-items: baseline;
        gap: 5px;
        margin-bottom: 20px;
    }

    .catalog-price strong {
        color: #ad8b4e;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 21px;
        font-weight: 700;
        transition: color .3s ease;
    }

    .catalog-price span {
        color: #858d87;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 13px;
        transition: color .3s ease;
    }

    .catalog-divider {
        border: 0;
        border-top: 1px solid #eeeae1;
        margin: 0 0 18px;
        transition: border-color .3s ease;
    }

    .catalog-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .catalog-status-label {
        color: #737c75;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 13px;
        font-weight: 500;
        transition: color .3s ease;
    }

    .catalog-condition {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 30px;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
    }

    .catalog-condition::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .condition-good {
        background: #e8f3e9;
        color: #397447;
    }

    .condition-maintenance {
        background: #fff2dc;
        color: #a36d1e;
    }

    .condition-damaged {
        background: #fbe9e7;
        color: #b5483d;
    }

    .catalog-detail {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        background: var(--forest);
        color: #fff;
        border: 1px solid var(--forest);
        border-radius: 50px;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        text-decoration: none;
        transition: all .3s ease;
    }

    .catalog-detail:hover {
        background: var(--gold);
        color: var(--forest);
        border-color: var(--gold);
    }

    .catalog-detail svg {
        transition: transform .3s ease;
    }

    .catalog-detail:hover svg {
        transform: translateX(5px);
    }

    .catalog-card:hover .catalog-type {
        color: var(--gold-light);
    }

    .catalog-card:hover .catalog-name {
        color: #fff;
    }

    .catalog-card:hover .catalog-description-card {
        color: rgba(255, 255, 255, .75);
    }

    .catalog-card:hover .catalog-location {
        color: rgba(255, 255, 255, .8);
    }

    .catalog-card:hover .catalog-location svg {
        color: var(--gold-light);
    }

    .catalog-card:hover .catalog-price strong {
        color: var(--gold-light);
    }

    .catalog-card:hover .catalog-price span {
        color: rgba(255, 255, 255, .7);
    }

    .catalog-card:hover .catalog-divider {
        border-top-color: rgba(255, 255, 255, .2);
    }

    .catalog-card:hover .catalog-status-label {
        color: rgba(255, 255, 255, .8);
    }

    .catalog-empty {
        background: #fff;
        padding: 75px 25px;
        text-align: center;
        border: 1px solid #e9e6dd;
        border-radius: 20px;
    }

    .catalog-empty-icon {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        border-radius: 50%;
        background: var(--cream);
        color: var(--forest);
    }

    .catalog-empty h3 {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 30px;
        margin-bottom: 15px;
    }

    .catalog-empty p {
        color: #858d87;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        margin-bottom: 25px;
    }

    .catalog-pagination {
        margin-top: 55px;
    }

    .catalog-pagination .pagination {
        justify-content: center;
        gap: 8px;
        margin-bottom: 0;
    }

    .catalog-pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        height: 42px;
        border: 1px solid #d8d3c6;
        border-radius: 50px !important;
        background: #fff;
        color: var(--forest);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        font-weight: 600;
        box-shadow: none;
        transition: all .3s ease;
    }

    .catalog-pagination .page-link:hover {
        background: var(--forest);
        color: #fff;
        border-color: var(--forest);
    }

    .catalog-pagination .page-item.active .page-link {
        background: var(--gold);
        color: var(--forest);
        border-color: var(--gold);
    }

    .catalog-pagination .page-item.disabled .page-link {
        background: #eeeae1;
        color: #a5a69f;
        border-color: #e3dfd5;
    }

    @keyframes catalogFadeUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 767px) {
        .catalog-hero {
            min-height: 310px;
        }

        .catalog-hero-content {
            padding: 60px 20px;
        }

        .catalog-hero-eyebrow {
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }

        .catalog-hero h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .catalog-hero p {
            font-size: 13px;
            line-height: 1.8;
        }

        .catalog-hero::before,
        .catalog-hero::after {
            width: 260px;
            height: 260px;
        }

        .catalog-hero::before {
            top: -165px;
            left: -120px;
        }

        .catalog-hero::after {
            right: -120px;
            bottom: -170px;
        }

        .catalog-content {
            padding: 50px 0 65px;
        }

        .catalog-heading {
            margin-bottom: 30px;
        }

        .catalog-image-wrapper {
            height: 230px;
        }

        .catalog-card-body {
            padding: 23px;
        }

        .catalog-name {
            font-size: 23px;
        }

        .catalog-description-card {
            min-height: auto;
        }

        .catalog-pagination {
            margin-top: 40px;
        }

        .catalog-pagination .pagination {
            gap: 5px;
        }

        .catalog-pagination .page-link {
            min-width: 36px;
            height: 36px;
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .catalog-hero-content,
        .catalog-heading,
        .catalog-card {
            animation: none;
        }

        .catalog-card,
        .catalog-image {
            transition: none;
        }
    }
</style>
@endpush

@section('content')

<section class="catalog-hero">
    <div class="container">
        <div class="catalog-hero-content">
            <span class="catalog-hero-eyebrow">NAKULA PADEL COURT</span>
            <h1>Temukan Lapangan <span>Terbaikmu.</span></h1>
            <p>
                Pilih berbagai lapangan padel dengan karakter dan suasana yang berbeda. 
                Temukan fasilitas yang sesuai dan nikmati pengalaman bermain yang lebih menyenangkan 
                bersama Nakula.
            </p>
        </div>
    </div>
</section>

<section class="catalog-content">
    <div class="container">

        <div class="catalog-heading">
            <div class="catalog-eyebrow">Temukan Tempat Bermainmu</div>

            <h2 class="catalog-title">
                Daftar Lapangan Padel
            </h2>

            <p class="catalog-description">
                Jelajahi berbagai pilihan lapangan padel dari berbagai lokasi.
                Temukan informasi lengkap dan pilih tempat yang sesuai
                untuk pengalaman bermainmu.
            </p>
        </div>

        <div class="row g-4">
            @forelse ($lapangans as $lapangan)
                <div class="col-md-6 col-lg-4">
                    <article class="catalog-card">

                        <div class="catalog-image-wrapper">
                            @if ($lapangan->gambar)
                                <img
                                    src="{{ asset('storage/' . $lapangan->gambar) }}"
                                    alt="{{ $lapangan->nama_lapangan }}"
                                    class="catalog-image"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >

                                <div class="catalog-no-image" style="display:none;">
                                    Gambar Tidak Tersedia
                                </div>
                            @else
                                <div class="catalog-no-image">
                                    Gambar Belum Tersedia
                                </div>
                            @endif

                            <div class="catalog-image-label">
                                {{ $lapangan->jenis }}
                            </div>
                        </div>

                        <div class="catalog-card-body">

                            <div class="catalog-type">
                                Nakula Padel Court
                            </div>

                            <h3 class="catalog-name">
                                {{ $lapangan->nama_lapangan }}
                            </h3>

                            <div class="catalog-location">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                                <span>{{ $lapangan->lokasi }}</span>
                            </div>

                            <div class="catalog-price">
                                <strong>Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</strong>
                                <span>/ jam</span>
                            </div>

                            <hr class="catalog-divider">

                            <div class="catalog-card-bottom">
                                <span class="catalog-status-label">Kondisi Lapangan</span>

                                <span class="catalog-condition {{ $lapangan->kondisi === 'Baik' ? 'condition-good' : ($lapangan->kondisi === 'Perlu Perawatan' ? 'condition-maintenance' : 'condition-damaged') }}">
                                    {{ $lapangan->kondisi }}
                                </span>
                            </div>

                            <a
                                href="{{ route('lapangan.detail', $lapangan->id) }}"
                                class="catalog-detail"
                            >
                                Lihat Detail Lapangan

                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </a>

                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="catalog-empty">

                        <div class="catalog-empty-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                            </svg>
                        </div>

                        <h3>Belum Ada Lapangan</h3>

                        <p>
                            Daftar lapangan belum tersedia saat ini.
                            Silakan kunjungi kembali nanti.
                        </p>

                    </div>
                </div>
            @endforelse
        </div>

        @if ($lapangans->hasPages())
            <div class="catalog-pagination">
                {{ $lapangans->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</section>

@endsection