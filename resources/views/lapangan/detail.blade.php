
@extends('layouts.app')
@section('title', $lapangan->nama_lapangan . ' | Nakula Padel Court')

@push('styles')
<style>
    .detail-section {
        background: var(--cream);
        padding: 45px 0 100px;
        min-height: 650px;
    }

    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--forest);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 30px;
        transition: .3s;
    }

    .detail-back:hover {
        color: #ad8b4e;
        transform: translateX(-4px);
    }

    .detail-card {
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 15px 45px rgba(16,43,36,.07);
    }

    .detail-image-wrapper {
        height: 460px;
        background: #e9e8e1;
        overflow: hidden;
    }

    .detail-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .detail-no-image {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #858d87;
        font-size: 15px;
    }

    .detail-content {
        padding: 45px;
    }

    .detail-eyebrow {
        color: #ad8b4e;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .detail-title {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: clamp(32px, 4vw, 45px);
        font-weight: 600;
        margin-bottom: 18px;
    }

    .detail-description {
        color: #737c75;
        font-size: 16px;
        line-height: 1.9;
        max-width: 750px;
        margin-bottom: 35px;
        white-space: pre-line;
    }

    .detail-divider {
        border: 0;
        border-top: 1px solid #eeeae1;
        margin-bottom: 30px;
    }

    .detail-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .detail-info-item {
        padding: 22px;
        background: #faf9f5;
        border: 1px solid #eeeae1;
        border-radius: 13px;
    }

    .detail-info-label {
        color: #858d87;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .detail-info-value {
        color: var(--forest);
        font-size: 17px;
        font-weight: 700;
        line-height: 1.6;
        margin: 0;
    }

    .detail-price {
        color: #ad8b4e;
        font-size: 23px;
        font-weight: 800;
        line-height: 1.4;
        margin: 0;
    }

    .detail-price span {
        color: #858d87;
        font-size: 13px;
        font-weight: 500;
    }

    .detail-condition {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
    }

    .detail-condition::before {
        content: '';
        width: 8px;
        height: 8px;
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

    .detail-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px solid #eeeae1;
    }

    .detail-footer-text {
        color: #737c75;
        font-size: 14px;
        margin: 0;
    }

    .detail-footer-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .detail-list-button,
    .detail-book-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 25px;
        border-radius: 30px;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .5px;
        border: 1px solid transparent;
        transition: .3s ease;
        box-shadow: 0 5px 15px rgba(16,43,36,.06);
    }

    .detail-list-button {
        background: #fff;
        color: var(--forest);
        border-color: #eaece7;
    }

    .detail-list-button:hover {
        background: #f5f2e9;
        color: var(--forest);
        border-color: #d8d3c5;
        transform: translateY(-3px);
        box-shadow: 0 9px 22px rgba(16,43,36,.10);
    }

    .detail-book-button {
        background: var(--forest);
        color: #fff;
        border-color: var(--forest);
    }

    .detail-book-button:hover {
        background: var(--gold);
        color: var(--forest);
        border-color: var(--gold);
        transform: translateY(-3px);
        box-shadow: 0 9px 22px rgba(198,166,107,.25);
    }

    .detail-list-button svg,
    .detail-book-button svg {
        transition: transform .3s ease;
    }

    .detail-list-button:hover svg,
    .detail-book-button:hover svg {
        transform: translateX(4px);
    }

    .detail-unavailable {
        color: #b5483d;
        background: #fbe9e7;
        padding: 13px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        border: 1px solid #f2d5d1;
    }

    @media (max-width: 767px) {
        .detail-section {
            padding: 30px 0 65px;
        }

        .detail-image-wrapper {
            height: 260px;
        }

        .detail-content {
            padding: 25px;
        }

        .detail-info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .detail-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .detail-footer-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .detail-list-button,
        .detail-book-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<section class="detail-section">
    <div class="container">
        <article class="detail-card">

            <div class="detail-image-wrapper">
                @if ($lapangan->gambar)
                    <img
                        src="{{ asset('storage/' . $lapangan->gambar) }}"
                        alt="{{ $lapangan->nama_lapangan }}"
                        class="detail-image"
                    >
                @else
                    <div class="detail-no-image">
                        Gambar Lapangan Belum Tersedia
                    </div>
                @endif
            </div>

            <div class="detail-content">

                <div class="detail-eyebrow">
                    Nakula Padel Court
                </div>

                <h1 class="detail-title">
                    {{ $lapangan->nama_lapangan }}
                </h1>

                <p class="detail-description">{{ $lapangan->deskripsi }}</p>

                <hr class="detail-divider">

                <div class="detail-info-grid">

                    <div class="detail-info-item">
                        <div class="detail-info-label">Harga Sewa</div>
                        <p class="detail-price">
                            Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                            <span>/ jam</span>
                        </p>
                    </div>

                    <div class="detail-info-item">
                        <div class="detail-info-label">Jenis Lapangan</div>
                        <p class="detail-info-value">
                            {{ $lapangan->jenis }}
                        </p>
                    </div>

                    <div class="detail-info-item">
                        <div class="detail-info-label">Kondisi Lapangan</div>
                        <div>
                            <span class="detail-condition {{ $lapangan->kondisi === 'Baik' ? 'condition-good' : ($lapangan->kondisi === 'Perlu Perawatan' ? 'condition-maintenance' : 'condition-damaged') }}">
                                {{ $lapangan->kondisi }}
                            </span>
                        </div>
                    </div>

                    <div class="detail-info-item">
                        <div class="detail-info-label">Lokasi Lapangan</div>
                        <p class="detail-info-value">
                            {{ $lapangan->lokasi }}
                        </p>
                    </div>

                </div>

                <div class="detail-footer">
                    <p class="detail-footer-text">
                        Temukan lapangan yang sesuai untuk pengalaman bermainmu.
                    </p>

                    <div class="detail-footer-actions">

                        <a href="{{ route('lapangan.index') }}" class="detail-list-button">
                            Lapangan Lainnya

                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"/>
                                <path d="m12 5 7 7-7 7"/>
                            </svg>
                        </a>

                        @if ($lapangan->kondisi === 'Baik')
                            <a href="{{ route('booking.create', $lapangan) }}" class="detail-book-button">
                                Booking Sekarang

                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <div class="detail-unavailable">
                                Lapangan Tidak Tersedia
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </article>
    </div>
</section>

@endsection