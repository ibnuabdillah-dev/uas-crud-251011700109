@extends('layouts.app')
@section('title', 'Galeri | Nakula Padel Court')

@push('styles')
<style>
    .gallery-hero,
    .gallery-section,
    .gallery-cta {
        font-family: 'DM Sans', sans-serif !important;
    }

    .gallery-hero {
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

    .gallery-hero::before,
    .gallery-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(231, 201, 142, .13);
        border-radius: 50%;
        pointer-events: none;
    }

    .gallery-hero::before {
        top: -210px;
        left: -95px;
    }

    .gallery-hero::after {
        right: -95px;
        bottom: -225px;
    }

    .gallery-hero-content {
        width: 100%;
        max-width: 750px;
        padding: 65px 20px;
        margin: 0 auto;
        animation: galleryFadeUp .9s ease both;
    }

    .gallery-eyebrow {
        display: inline-block;
        color: var(--gold-light);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        margin-bottom: 20px;
    }

    .gallery-hero h1 {
        color: var(--white);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(38px, 5vw, 55px);
        font-weight: 600;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .gallery-hero h1 span {
        color: var(--gold-light);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-style: italic;
    }

    .gallery-hero p {
        color: rgba(255, 255, 255, .75);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 15px;
        line-height: 1.9;
        max-width: 590px;
        margin: 0 auto;
    }

    .gallery-section {
        padding: 90px 0 110px;
        background: var(--cream);
    }

    .gallery-heading {
        text-align: center;
        margin-bottom: 45px;
        animation: galleryFadeUp .9s ease both;
    }

    .gallery-heading span {
        color: #a9874d;
        font-family: 'DM Sans', sans-serif !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2.5px;
    }

    .gallery-heading h2 {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(32px, 4vw, 43px);
        font-weight: 600;
        margin: 13px 0;
    }

    .gallery-heading p {
        color: var(--muted);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        line-height: 1.8;
        max-width: 600px;
        margin: 0 auto;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-auto-rows: 245px;
        gap: 22px;
    }

    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        background: var(--forest);
        isolation: isolate;
        animation: galleryFadeUp .8s ease both;
        transition: transform .4s ease, box-shadow .4s ease;
    }

    .gallery-item:nth-child(2) {
        animation-delay: .1s;
    }

    .gallery-item:nth-child(3) {
        animation-delay: .2s;
    }

    .gallery-item:nth-child(4) {
        animation-delay: .3s;
    }

    .gallery-item:nth-child(5) {
        animation-delay: .4s;
    }

    .gallery-item:nth-child(6) {
        animation-delay: .5s;
    }

    .gallery-item:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 35px rgba(16, 43, 36, .18);
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .65s ease;
    }

    .gallery-item::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 35%, rgba(5, 23, 18, .85));
        opacity: .85;
        transition: opacity .35s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.09);
    }

    .gallery-item:hover::after {
        opacity: 1;
    }

    .gallery-caption {
        position: absolute;
        z-index: 2;
        left: 25px;
        right: 25px;
        bottom: 23px;
    }

    .gallery-caption span {
        display: inline-block;
        color: var(--gold-light);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .gallery-caption h3 {
        color: var(--white);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 21px;
        font-weight: 600;
        margin: 0;
    }

    .gallery-caption p {
        color: rgba(255, 255, 255, .8);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 13px;
        line-height: 1.6;
        margin: 8px 0 0;
    }

    .gallery-empty {
        grid-column: 1 / -1;
        padding: 65px 25px;
        text-align: center;
        background: #fff;
        border: 1px dashed rgba(16, 43, 36, .2);
        border-radius: 18px;
    }

    .gallery-empty h3 {
        color: var(--forest);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: 24px;
        margin-bottom: 10px;
    }

    .gallery-empty p {
        color: var(--muted);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        margin: 0;
    }

    .gallery-cta {
        padding: 80px 0;
        background: var(--forest);
        text-align: center;
    }

    .gallery-cta h2 {
        color: var(--white);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 600;
        margin-bottom: 15px;
    }

    .gallery-cta h2 span {
        color: var(--gold-light);
        font-family: 'Playfair Display', Georgia, serif !important;
        font-style: italic;
    }

    .gallery-cta p {
        color: rgba(255, 255, 255, .7);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        line-height: 1.8;
        max-width: 570px;
        margin: 0 auto 28px;
    }

    .gallery-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 30px;
        border: 1px solid var(--gold);
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold-light), var(--gold));
        color: var(--forest);
        font-family: 'DM Sans', sans-serif !important;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
    }

    .gallery-btn:hover {
        background: transparent;
        color: var(--gold-light);
        border-color: var(--gold-light);
        transform: translateY(-4px);
    }

    @keyframes galleryFadeUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 991px) {
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .gallery-hero {
            min-height: 310px;
        }

        .gallery-hero-content {
            padding: 60px 20px;
        }

        .gallery-eyebrow {
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }

        .gallery-hero h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .gallery-hero p {
            font-size: 13px;
            line-height: 1.8;
        }

        .gallery-hero::before,
        .gallery-hero::after {
            width: 260px;
            height: 260px;
        }

        .gallery-hero::before {
            top: -165px;
            left: -120px;
        }

        .gallery-hero::after {
            right: -120px;
            bottom: -170px;
        }

        .gallery-section {
            padding: 65px 0 75px;
        }

        .gallery-grid {
            grid-template-columns: 1fr;
            grid-auto-rows: 260px;
            gap: 17px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gallery-hero-content,
        .gallery-heading,
        .gallery-item {
            animation: none;
        }

        .gallery-item,
        .gallery-item img {
            transition: none;
        }
    }
</style>
@endpush

@section('content')

<section class="gallery-hero">
    <div class="container">
        <div class="gallery-hero-content">
            <span class="gallery-eyebrow">GALERI NAKULA PADEL COURT</span>
            <h1>Momen di Balik <span>Permainan.</span></h1>
            <p>
                Lihat lebih dekat suasana lapangan, fasilitas, dan keseruan
                olahraga padel. Temukan inspirasi untuk pengalaman bermain
                berikutnya bersama Nakula.
            </p>
        </div>
    </div>
</section>

<section class="gallery-section">
    <div class="container">
        <div class="gallery-heading">
            <span>KOLEKSI KAMI</span>
            <h2>Jelajahi Galeri Nakula</h2>
            <p>
                Berbagai suasana dan sudut menarik dari dunia padel
                yang bisa menjadi inspirasi tempat bermainmu.
            </p>
        </div>

        <div class="gallery-grid">
            @forelse ($galleries as $gallery)
                <div class="gallery-item">
                    <img
                        src="{{ asset('storage/' . $gallery->gambar) }}"
                        alt="{{ $gallery->judul }}"
                    >

                    <div class="gallery-caption">
                        <span>NAKULA PADEL COURT</span>
                        <h3>{{ $gallery->judul }}</h3>

                        @if ($gallery->deskripsi)
                            <p>{{ $gallery->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="gallery-empty">
                    <h3>Galeri Belum Tersedia</h3>
                    <p>Foto-foto Nakula Padel Court akan ditampilkan di sini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection