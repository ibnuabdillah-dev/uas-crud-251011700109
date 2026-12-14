@extends('layouts.app')
@section('title', 'Booking Berhasil | Nakula Padel Court')

@push('styles')
<style>
    .success-section {
        min-height: 75vh;
        background: var(--cream);
        padding: 75px 0 100px;
        display: flex;
        align-items: center;
    }

    .success-card {
        max-width: 680px;
        margin: auto;
        padding: 50px;
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 15px 45px rgba(16,43,36,.07);
        text-align: center;
    }

    .success-icon {
        width: 85px;
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        background: #e8f3e9;
        color: #397447;
        border-radius: 50%;
        font-size: 40px;
    }

    .success-eyebrow {
        color: #ad8b4e;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        margin-bottom: 12px;
    }

    .success-title {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: clamp(29px, 4vw, 40px);
        font-weight: 600;
        margin-bottom: 15px;
    }

    .success-description {
        color: #737c75;
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .success-details {
        padding: 25px;
        background: #faf9f5;
        border: 1px solid #eeeae1;
        border-radius: 13px;
        text-align: left;
        margin-bottom: 28px;
    }

    .success-details-title {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .success-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #eeeae1;
        font-size: 13px;
    }

    .success-row:last-child {
        border-bottom: none;
    }

    .success-label {
        color: #858d87;
    }

    .success-value {
        color: var(--forest);
        font-weight: 700;
        text-align: right;
    }

    .success-total {
        color: #ad8b4e;
        font-size: 18px;
        font-weight: 800;
    }

    .success-status {
        display: inline-block;
        padding: 7px 15px;
        background: #fff2dc;
        color: #a36d1e;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .success-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 15px 28px;
        background: var(--forest);
        color: #fff;
        text-decoration: none;
        border: 1px solid var(--forest);
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        box-shadow: 0 7px 18px rgba(16,43,36,.14);
        transition: all .35s ease;
    }

    .success-button i {
        font-size: 16px;
        transition: transform .35s ease;
    }

    .success-button:hover {
        background: var(--gold);
        border-color: var(--gold);
        color: var(--forest);
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(173,139,78,.25);
    }

    .success-button:hover i {
        transform: translateX(5px);
    }

    .success-button:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16,43,36,.12);
    }

    .success-note {
        color: #858d87;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 20px;
        margin-bottom: 0;
    }

    @media (max-width: 575px) {
        .success-section {
            padding: 45px 0 65px;
        }

        .success-card {
            padding: 30px 20px;
        }

        .success-details {
            padding: 18px;
        }

        .success-row {
            font-size: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .success-button,
        .success-button i {
            transition: none;
        }
    }
</style>
@endpush

@section('content')

<section class="success-section">
    <div class="container">

        <div class="success-card">

            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>

            <div class="success-eyebrow">Nakula Padel Court</div>

            <h1 class="success-title">Booking Berhasil Dikirim!</h1>

            <p class="success-description">
                Terima kasih telah memilih Nakula Padel Court.
                Pemesanan kamu sudah kami terima dan sedang menunggu konfirmasi dari admin.
            </p>

            <div class="success-details">
                <h2 class="success-details-title">Detail Pemesanan</h2>

                <div class="success-row">
                    <span class="success-label">Nomor Booking</span>
                    <span class="success-value">#{{ str_pad($pemesanan->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Nama Penyewa</span>
                    <span class="success-value">{{ $pemesanan->penyewa->nama }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Nomor WhatsApp</span>
                    <span class="success-value">{{ $pemesanan->penyewa->no_telepon }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Nama Lapangan</span>
                    <span class="success-value">{{ $pemesanan->lapangan->nama_lapangan }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Tanggal Sewa</span>
                    <span class="success-value">{{ $pemesanan->tanggal_sewa->format('d M Y') }}</span>
                </div>

                <div class="success-row">
                    <span class="success-label">Jam Bermain</span>
                    <span class="success-value">
                        {{ substr($pemesanan->jam_mulai, 0, 5) }} - {{ substr($pemesanan->jam_selesai, 0, 5) }}
                    </span>
                </div>

                <div class="success-row">
                    <span class="success-label">Total Pembayaran</span>
                    <span class="success-total">
                        Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                <div class="success-row">
                    <span class="success-label">Status</span>
                    <span class="success-status">{{ $pemesanan->status }}</span>
                </div>
            </div>

            <a href="{{ route('home') }}" class="success-button">
                KEMBALI KE BERANDA
                <i class="fas fa-arrow-right"></i>
            </a>

            <p class="success-note">
                Silakan tunggu konfirmasi admin melalui nomor WhatsApp yang telah kamu daftarkan.
            </p>

        </div>

    </div>
</section>

@endsection