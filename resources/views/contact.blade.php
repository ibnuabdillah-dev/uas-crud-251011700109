@extends('layouts.app')
@section('title', 'Kontak | Nakula Padel Court')
@push('styles')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .contact-hero,
    .contact-section {
        font-family: 'DM Sans', sans-serif;
    }

    .contact-hero {
        background: var(--forest);
        padding: 85px 0 95px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before,
    .contact-hero::after {
        content: '';
        position: absolute;
        border: 1px solid rgba(198, 166, 107, .18);
        border-radius: 50%;
        pointer-events: none;
    }

    .contact-hero::before {
        width: 400px;
        height: 400px;
        top: -230px;
        left: -100px;
    }

    .contact-hero::after {
        width: 500px;
        height: 500px;
        bottom: -350px;
        right: -100px;
    }

    .contact-hero .container {
        z-index: 1;
    }

    .contact-eyebrow {
        color: var(--gold-light);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 4px;
        text-transform: uppercase;
        margin-bottom: 18px;
        animation: fadeUp .6s ease both;
    }

    .contact-hero h1 {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: clamp(42px, 5vw, 66px);
        font-weight: 700;
        margin-bottom: 18px;
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
    }

    .contact-hero h1 span {
        color: var(--gold-light);
    }

    .contact-hero p {
        color: rgba(255,255,255,.72);
        max-width: 600px;
        margin: auto;
        line-height: 1.9;
        font-size: 15px;
        animation: fadeUp .7s ease both;
        animation-delay: .2s;
    }

    .contact-section {
        padding: 85px 0;
        background: #f7f8f5;
    }

    .contact-heading {
        margin-bottom: 45px;
        animation: fadeUp .7s ease both;
    }

    .contact-heading .eyebrow {
        color: #a88950;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .contact-heading h2 {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 45px);
        font-weight: 700;
        margin-bottom: 14px;
    }

    .contact-heading p {
        color: var(--muted);
        line-height: 1.9;
        max-width: 650px;
        font-size: 14px;
    }

    .contact-form-card {
        background: var(--white);
        border: 1px solid #eaece7;
        border-radius: 24px;
        padding: 38px;
        box-shadow: 0 12px 40px rgba(16,43,36,.06);
        height: 100%;
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .contact-form-card:hover {
        box-shadow: 0 18px 45px rgba(16,43,36,.09);
        transform: translateY(-4px);
    }

    .contact-form-card h3 {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .contact-form-card .form-description {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 28px;
    }

    .contact-form-card label {
        color: var(--forest);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .contact-form-card .form-control {
        background: #faf9f5;
        border: 1px solid #e8e5dc;
        border-radius: 12px;
        padding: 13px 15px;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        transition: .3s ease;
    }

    .contact-form-card .form-control::placeholder {
        color: #a4aaa5;
        font-size: 13px;
    }

    .contact-form-card .form-control:focus {
        background: var(--white);
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(198,166,107,.13);
    }

    .contact-form-card textarea {
        min-height: 155px;
        resize: vertical;
    }

    .contact-submit {
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 50px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--forest);
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 800;
        transition: .3s ease;
    }

    .contact-submit:hover {
        background: var(--forest);
        color: var(--gold-light);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(16,43,36,.15);
    }

    .contact-info-panel {
        background: var(--forest);
        border-radius: 24px;
        padding: 40px;
        height: 100%;
        color: var(--white);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        animation: fadeUp .7s ease both;
        animation-delay: .2s;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .contact-info-panel:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 40px rgba(16,43,36,.15);
    }

    .contact-info-panel::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(198,166,107,.15);
        border-radius: 50%;
        right: -170px;
        top: -150px;
        pointer-events: none;
    }

    .contact-info-panel::after {
        content: '';
        position: absolute;
        width: 240px;
        height: 240px;
        border: 1px solid rgba(198,166,107,.12);
        border-radius: 50%;
        left: -150px;
        bottom: -130px;
        pointer-events: none;
    }

    .contact-info-content {
        position: relative;
        z-index: 1;
    }

    .contact-info-eyebrow {
        color: var(--gold-light);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .contact-info-panel h3 {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 15px;
    }

    .contact-info-description {
        color: rgba(255,255,255,.68);
        font-size: 14px;
        line-height: 1.9;
        margin-bottom: 35px;
    }

    .contact-detail {
        display: flex;
        align-items: flex-start;
        gap: 17px;
        padding: 20px 0;
        border-bottom: 1px solid rgba(255,255,255,.13);
        transition: padding-left .3s ease;
    }

    .contact-detail:first-of-type {
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .contact-detail:hover {
        padding-left: 5px;
    }

    .contact-detail-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 13px;
        background: rgba(198,166,107,.15);
        color: var(--gold-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: .3s ease;
    }

    .contact-detail:hover .contact-detail-icon {
        background: var(--gold);
        color: var(--forest);
        transform: scale(1.05);
    }

    .contact-detail h5 {
        font-family: 'DM Sans', sans-serif;
        color: var(--gold-light);
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .contact-detail p,
    .contact-detail a {
        color: rgba(255,255,255,.82);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
        overflow-wrap: anywhere;
        text-decoration: none;
    }

    .contact-detail a {
        transition: .3s ease;
    }

    .contact-detail a:hover {
        color: var(--gold-light);
    }

    .contact-map-button {
        display: block;
        text-align: center;
        text-decoration: none;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        color: var(--forest);
        border-radius: 50px;
        padding: 15px 20px;
        margin-top: 30px;
        font-size: 14px;
        font-weight: 800;
        transition: .3s ease;
    }

    .contact-map-button:hover {
        background: var(--white);
        color: var(--forest);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.15);
    }

    .contact-bottom-note {
        color: rgba(255,255,255,.55);
        font-size: 12px;
        line-height: 1.8;
        margin-top: 22px;
        text-align: center;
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
        .contact-info-panel {
            padding: 32px;
        }

        .contact-form-card {
            padding: 32px;
        }
    }

    @media (max-width: 767px) {
        .contact-hero {
            padding: 65px 20px 75px;
        }

        .contact-section {
            padding: 60px 0;
        }

        .contact-form-card,
        .contact-info-panel {
            padding: 27px;
        }

        .contact-info-panel h3 {
            font-size: 28px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .contact-hero *,
        .contact-heading,
        .contact-form-card,
        .contact-info-panel {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')

<section class="contact-hero">
    <div class="container position-relative">
        <div class="contact-eyebrow">Kami Siap Membantu</div>

        <h1>Hubungi <span>Kami.</span></h1>

        <p>
            Ada pertanyaan, masukan, atau ingin mengetahui lebih lanjut
            tentang Nakula Padel Court? Kami siap membantu memberikan
            informasi yang kamu butuhkan.
        </p>
    </div>
</section>

<section class="contact-section">
    <div class="container">

        <div class="contact-heading text-center">
            <div class="eyebrow">Tetap Terhubung</div>

            <h2>Hubungi Nakula Padel Court</h2>

            <p class="mx-auto">
                Kami selalu terbuka untuk setiap pertanyaan dan informasi
                seputar layanan serta fasilitas lapangan padel kami.
                Silakan kirim pesan atau hubungi kami melalui informasi
                kontak yang tersedia.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">

            <div class="col-lg-7">
                <div class="contact-form-card">

                    <h3>Kirim Pesan</h3>

                    <p class="form-description">
                        Punya pertanyaan atau ingin mengetahui informasi
                        lebih lanjut? Isi formulir berikut dan sampaikan
                        pesanmu kepada tim Nakula.
                    </p>

                    <form action="mailto:info@nakulapadel.com" method="GET">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="nama">Nama Lengkap</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nama"
                                    name="nama"
                                    placeholder="Masukkan nama kamu"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="email">Alamat Email</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="nama@email.com"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="subjek">Subjek</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="subjek"
                                    name="subject"
                                    placeholder="Tuliskan topik pesanmu"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="pesan">Pesan</label>
                                <textarea
                                    class="form-control"
                                    id="pesan"
                                    name="body"
                                    placeholder="Tuliskan pertanyaan atau pesanmu di sini..."
                                    required
                                ></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="contact-submit">
                                    Kirim Pesan
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="contact-info-panel">

                    <div class="contact-info-content">

                        <div class="contact-info-eyebrow">
                            Informasi Kontak
                        </div>

                        <h3>Mari Terhubung dengan Kami.</h3>

                        <p class="contact-info-description">
                            Temukan informasi kontak resmi Nakula Padel Court.
                            Kami siap membantu menjawab pertanyaan dan memberikan
                            informasi yang kamu perlukan.
                        </p>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>
                                <h5>Alamat</h5>
                                <p>Bintaro Sektor 9</p>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>
                                <h5>Email</h5>
                                <a href="mailto:info@nakulapadel.com">
                                    info@nakulapadel.com
                                </a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="contact-detail-icon">
                                <i class="bi bi-telephone"></i>
                            </div>

                            <div>
                                <h5>Telepon</h5>
                                <a href="tel:+6282189940784">
                                    +62 821 - 8994 - 0784
                                </a>
                            </div>
                        </div>

                        <a
                            href="https://maps.app.goo.gl/RgV9GYRTR3X74sLT6"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="contact-map-button"
                        >
                            <i class="bi bi-map me-2"></i>
                            Lihat Lokasi Kami
                            <i class="bi bi-arrow-up-right ms-2"></i>
                        </a>

                        <div class="contact-bottom-note">
                            Kami menantikan kesempatan untuk menyambutmu
                            di Nakula Padel Court.
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection