@extends('layouts.app')
@section('title', 'Tentang Kami | Nakula Padel Court')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
    .about-hero,
    .about-story,
    .vision-section,
    .values-section,
    .about-cta {
        font-family: 'DM Sans', sans-serif;
    }

    .about-hero {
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

    .about-hero::before,
    .about-hero::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 360px;
        height: 360px;
        border: 1px solid rgba(231, 201, 142, .13);
        border-radius: 50%;
        pointer-events: none;
    }

    .about-hero::before {
        top: -210px;
        left: -95px;
    }

    .about-hero::after {
        right: -95px;
        bottom: -225px;
    }

    .about-hero-content {
        width: 100%;
        max-width: 850px;
        padding: 65px 20px;
        margin: 0 auto;
    }

    .about-eyebrow {
        display: inline-block;
        color: var(--gold-light);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .about-hero-content .about-eyebrow {
        animation: fadeUp .6s ease both;
    }

    .about-hero h1 {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: clamp(38px, 5vw, 58px);
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 20px;
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
    }

    .about-hero h1 span {
        color: var(--gold-light);
        font-style: italic;
    }

    .about-hero p {
        color: rgba(255, 255, 255, .75);
        font-size: 15px;
        line-height: 1.9;
        max-width: 650px;
        margin: 0 auto;
        animation: fadeUp .7s ease both;
        animation-delay: .2s;
    }

    .about-story {
        padding: 110px 0;
        background: var(--cream);
    }

    .story-image-wrapper {
        position: relative;
        padding: 0 25px 25px 0;
        animation: fadeUp .8s ease both;
    }

    .story-image-wrapper::before {
        content: '';
        position: absolute;
        right: 0;
        bottom: 0;
        width: 75%;
        height: 75%;
        border: 2px solid var(--gold);
        border-radius: 20px;
    }

    .story-image {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 440px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 18px 45px rgba(16, 43, 36, .15);
        transition: transform .4s ease;
    }

    .story-image-wrapper:hover .story-image {
        transform: translate(7px, -7px);
    }

    .story-content {
        padding-left: 35px;
        animation: fadeUp .8s ease both;
        animation-delay: .15s;
    }

    .section-eyebrow {
        color: #a9874d;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .section-heading {
        font-family: 'Playfair Display', serif;
        color: var(--forest);
        font-size: clamp(32px, 4vw, 45px);
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 22px;
    }

    .story-content p {
        color: var(--muted);
        font-size: 14px;
        line-height: 2;
        margin-bottom: 17px;
    }

    .story-highlight {
        border-left: 3px solid var(--gold);
        padding: 5px 0 5px 20px;
        margin-top: 27px;
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-style: italic;
        line-height: 1.7;
    }

    .vision-section {
        padding: 100px 0;
        background: var(--forest);
        position: relative;
        overflow: hidden;
    }

    .vision-section::before {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        border: 1px solid rgba(198, 166, 107, .12);
        border-radius: 50%;
        top: -280px;
        left: -180px;
        pointer-events: none;
    }

    .vision-section::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border: 1px solid rgba(198, 166, 107, .10);
        border-radius: 50%;
        right: -200px;
        bottom: -250px;
        pointer-events: none;
    }

    .vision-section .container {
        z-index: 1;
    }

    .vision-section .about-eyebrow {
        animation: fadeUp .6s ease both;
    }

    .vision-heading {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: clamp(34px, 4vw, 45px);
        font-weight: 600;
        margin-bottom: 15px;
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
    }

    .vision-subtitle {
        color: rgba(255, 255, 255, .65);
        font-size: 14px;
        line-height: 1.9;
        max-width: 620px;
        margin: 0 auto;
        animation: fadeUp .7s ease both;
        animation-delay: .2s;
    }

    .vision-card {
        height: 100%;
        padding: 42px 35px;
        border: 1px solid rgba(198, 166, 107, .3);
        border-radius: 20px;
        background: rgba(255, 255, 255, .045);
        text-align: center;
        transition: all .35s ease;
        animation: fadeUp .7s ease both;
    }

    .vision-card:nth-child(1) {
        animation-delay: .15s;
    }

    .vision-card:nth-child(2) {
        animation-delay: .25s;
    }

    .vision-card:hover {
        background: var(--gold);
        border-color: var(--gold-light);
        transform: translateY(-8px);
        box-shadow: 0 18px 35px rgba(0, 0, 0, .18);
    }

    .vision-icon {
        width: 76px;
        height: 76px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(198, 166, 107, .15);
        border: 1px solid rgba(231, 201, 142, .4);
        color: var(--gold-light);
        font-size: 27px;
        margin: 0 auto 27px;
        transition: all .35s ease;
    }

    .vision-card:hover .vision-icon {
        background: var(--forest);
        border-color: var(--forest);
        color: var(--gold-light);
        transform: scale(1.08);
    }

    .vision-card h3 {
        color: var(--gold-light);
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 18px;
        transition: color .35s ease;
    }

    .vision-card p {
        color: rgba(255, 255, 255, .72);
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 0;
        transition: color .35s ease;
    }

    .vision-card:hover h3 {
        color: var(--forest);
    }

    .vision-card:hover p {
        color: rgba(16, 43, 36, .85);
    }

    .values-section {
        padding: 105px 0;
        background: var(--cream);
    }

    .values-section .text-center {
        animation: fadeUp .7s ease both;
    }

    .values-section .text-center p {
        color: var(--muted);
        font-family: 'DM Sans', sans-serif;
        line-height: 1.9;
        font-size: 14px;
    }

    .value-card {
        height: 100%;
        padding: 32px 27px;
        background: var(--white);
        border: 1px solid #eae5d9;
        border-radius: 18px;
        transition: all .35s ease;
        animation: fadeUp .7s ease both;
    }

    .value-card:nth-child(1) {
        animation-delay: .1s;
    }

    .value-card:nth-child(2) {
        animation-delay: .2s;
    }

    .value-card:nth-child(3) {
        animation-delay: .3s;
    }

    .value-card:hover {
        background: var(--forest);
        border-color: var(--gold);
        transform: translateY(-8px);
        box-shadow: 0 18px 35px rgba(16, 43, 36, .15);
    }

    .value-number {
        color: var(--gold);
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .value-card h4 {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-weight: 600;
        margin-bottom: 12px;
        transition: color .35s ease;
    }

    .value-card p {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 0;
        transition: color .35s ease;
    }

    .value-card:hover h4 {
        color: var(--gold-light);
    }

    .value-card:hover p {
        color: rgba(255, 255, 255, .75);
    }

    .about-cta {
        padding: 85px 0;
        background: linear-gradient(135deg, #102b24, #0b251e);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .about-cta .container {
        animation: fadeUp .8s ease both;
    }

    .about-cta h2 {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 47px);
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 18px;
    }

    .about-cta h2 span {
        color: var(--gold-light);
        font-style: italic;
    }

    .about-cta p {
        color: rgba(255, 255, 255, .72);
        font-size: 14px;
        line-height: 1.9;
        max-width: 620px;
        margin: 0 auto 30px;
    }

    .about-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 32px;
        border: 1px solid var(--gold);
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold-light), var(--gold));
        color: var(--forest);
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: all .3s ease;
    }

    .about-btn:hover {
        background: transparent;
        color: var(--gold-light);
        border-color: var(--gold-light);
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(198, 166, 107, .2);
    }

    .about-btn i {
        transition: transform .3s ease;
    }

    .about-btn:hover i {
        transform: translateX(5px);
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(22px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 991px) {
        .about-story {
            padding: 80px 0;
        }

        .story-content {
            padding-left: 0;
            margin-top: 35px;
        }

        .vision-section,
        .values-section {
            padding: 80px 0;
        }
    }

    @media (max-width: 767px) {
        .about-hero {
            min-height: 310px;
        }

        .about-hero-content {
            padding: 60px 20px;
        }

        .about-eyebrow {
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 16px;
        }

        .about-hero h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .about-hero p {
            font-size: 13px;
            line-height: 1.8;
        }

        .about-hero::before,
        .about-hero::after {
            width: 260px;
            height: 260px;
        }

        .about-hero::before {
            top: -165px;
            left: -120px;
        }

        .about-hero::after {
            right: -120px;
            bottom: -170px;
        }

        .story-image {
            height: 320px;
        }

        .section-heading {
            font-size: 34px;
        }

        .vision-heading {
            font-size: 34px;
        }

        .vision-card,
        .value-card {
            padding: 28px 24px;
        }

        .vision-icon {
            width: 68px;
            height: 68px;
            font-size: 25px;
        }

        .about-cta {
            padding: 70px 0;
        }

        .about-btn {
            width: 100%;
            max-width: 320px;
            padding: 14px 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .about-hero *,
        .story-image-wrapper,
        .story-content,
        .vision-section *,
        .values-section *,
        .about-cta * {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

<section class="about-hero">
    <div class="container">
        <div class="about-hero-content">
            <span class="about-eyebrow">TENTANG KAMI</span>
            <h1>Mengenal Nakula <br><span>Lebih Dekat.</span></br></h1>
            <p>
                Kami percaya lapangan yang baik bukan cuma soal pantulan bola yang pas,
                tapi juga ruang yang menjaga ritme tubuh, fokus pikiran, dan keakraban setelah
                pertandingan usai.
            </p>
        </div>
    </div>
</section>

<section class="about-story">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="story-image-wrapper">
                    <img
                        src="{{ $profile?->foto ? asset('storage/' . $profile->foto) : 'https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?auto=format&fit=crop&w=1000&q=85' }}"
                        alt="{{ $profile?->nama_perusahaan ?? 'Lapangan olahraga padel' }}"
                        class="story-image"
                    >
                </div>
            </div>

            <div class="col-lg-6">
                <div class="story-content">
                    <div class="section-eyebrow">Cerita Kami</div>
                    <h2 class="section-heading">Lebih Dekat dengan Dunia Padel</h2>

                    <p>
                        {{ $profile?->deskripsi ?? 'Nakula Padel Court merupakan platform informasi yang dirancang untuk memudahkan masyarakat menemukan berbagai pilihan lapangan padel dalam satu tempat.' }}
                    </p>

                    <p>
                        Kami memahami bahwa menemukan tempat bermain yang sesuai
                        bukan selalu hal yang mudah. Karena itu, Nakula hadir untuk
                        menyajikan informasi lapangan, lokasi, jenis lapangan, serta
                        kondisi fasilitas secara lebih praktis.
                    </p>

                    <p>
                        Melalui Nakula, kami ingin membantu siapa pun yang ingin
                        mengenal olahraga padel dan menemukan tempat yang tepat
                        untuk mulai bermain.
                    </p>

                    <div class="story-highlight">
                        "Temukan Lapangan, Nikmati Permainan."
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="vision-section">
    <div class="container position-relative">
        <div class="text-center mb-5">
            <div class="about-eyebrow">ARAH DAN TUJUAN</div>
            <h2 class="vision-heading">Visi & Misi Kami</h2>
            <p class="vision-subtitle">
                Menjadi bagian dari pengalaman olahraga yang lebih mudah diakses
                melalui informasi yang jelas dan bermanfaat.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="vision-card">
                    <div class="vision-icon">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h3>Visi</h3>
                    <p>
                        {!! $profile?->visi ? nl2br(e($profile->visi)) : 'Menjadi platform informasi lapangan padel yang memudahkan masyarakat dalam menemukan tempat bermain yang sesuai, sekaligus mendukung perkembangan olahraga padel.' !!}
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="vision-card">
                    <div class="vision-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Misi</h3>
                    <p>
                        {!! $profile?->misi ? nl2br(e($profile->misi)) : 'Menyediakan informasi lapangan padel yang mudah dipahami, membantu pengguna mengenali lokasi dan kondisi lapangan, serta menghadirkan pengalaman pencarian yang praktis.' !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="values-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-eyebrow">Nilai Kami</div>
            <h2 class="section-heading">Apa yang Kami Utamakan?</h2>
            <p class="mx-auto" style="max-width: 620px;">
                Setiap informasi yang kami hadirkan berangkat dari keinginan
                untuk memberikan pengalaman pencarian lapangan yang lebih baik.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-number">01</div>
                    <h4>Kemudahan</h4>
                    <p>
                        Membantu pengguna menemukan informasi lapangan padel
                        tanpa harus mencarinya dari berbagai sumber.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-number">02</div>
                    <h4>Informasi Jelas</h4>
                    <p>
                        Menampilkan informasi mengenai nama, jenis, lokasi,
                        dan kondisi lapangan agar mudah dipahami.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="value-card">
                    <div class="value-number">03</div>
                    <h4>Pengalaman</h4>
                    <p>
                        Menghadirkan pengalaman menjelajahi pilihan lapangan
                        yang nyaman, praktis, dan menyenangkan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="about-cta">
    <div class="container">
        <h2>Siap Menemukan <span>Lapangan Favoritmu?</span></h2>
        <p>
            Jelajahi berbagai pilihan lapangan padel dan temukan tempat
            yang sesuai untuk pengalaman bermain berikutnya.
        </p>

        <a href="{{ route('lapangan.index') }}" class="about-btn">
            Jelajahi Lapangan Terbaik Kam
            <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

@endsection
