@extends('admin.layouts.app')
@section('title', 'Detail Lapangan | Nakula Padel Court')
@section('page-title', 'Detail Lapangan')
@section('page-description', 'Informasi lengkap fasilitas lapangan Nakula Padel Court')

@section('content')

<style>
    .detail-admin-section {
        min-height: 85vh;
        padding: 45px 40px 70px;
        background: #f5f2e9;
    }

    .detail-admin-section .container {
        max-width: 1180px;
    }

    .detail-admin-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 35px;
        animation: fadeDown .6s ease;
    }

    .detail-admin-header span {
        color: #b3955d;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .detail-admin-header h1 {
        margin: 12px 0 0;
        color: #123d32;
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
    }

    .detail-admin-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9e3d6;
        border-radius: 30px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, .05);
        animation: fadeUp .7s ease;
        transition: box-shadow .35s ease;
    }

    .detail-admin-card:hover {
        box-shadow: 0 16px 40px rgba(18, 61, 50, .10);
    }

    .detail-admin-image-wrapper {
        width: 100%;
        height: 420px;
        overflow: hidden;
        background: #e9e5db;
    }

    .detail-admin-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .detail-admin-card:hover .detail-admin-image {
        transform: scale(1.035);
    }

    .detail-admin-no-image {
        display: flex;
        width: 100%;
        height: 100%;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #999;
    }

    .detail-admin-content {
        padding: 45px 50px;
    }

    .detail-admin-title {
        margin: 0 0 18px;
        color: #123d32;
        font-size: 30px;
        font-weight: 800;
        line-height: 1.4;
    }

    .detail-admin-code {
        display: inline-block;
        margin-bottom: 22px;
        color: #987943;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .detail-admin-badge {
        display: inline-flex;
        align-items: center;
        margin-bottom: 35px;
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
    }

    .badge-baik {
        color: #237a43;
        background: #e1f3e8;
    }

    .badge-perawatan {
        color: #a36a0a;
        background: #fff1d6;
    }

    .badge-rusak {
        color: #b52b2b;
        background: #fce5e5;
    }

    .detail-admin-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        margin-bottom: 35px;
    }

    .detail-admin-item {
        min-height: 120px;
        padding: 26px 28px;
        background: linear-gradient(145deg, #fff, #f8f7f1);
        border: 1px solid rgba(179, 149, 93, .2);
        border-radius: 22px;
        box-shadow: 0 5px 18px rgba(18, 61, 50, .035);
        transition: all .35s ease;
    }

    .detail-admin-item:hover {
        background: #fff;
        border-color: rgba(179, 149, 93, .65);
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(18, 61, 50, .09);
    }

    .detail-admin-item span {
        display: block;
        margin-bottom: 12px;
        color: #929292;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }

    .detail-admin-item strong {
        color: #123d32;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .detail-admin-description {
        padding: 30px 33px;
        background: #faf9f5;
        border: 1px solid #eee9dd;
        border-radius: 22px;
        transition: all .35s ease;
    }

    .detail-admin-description:hover {
        border-color: rgba(179, 149, 93, .55);
        box-shadow: 0 8px 20px rgba(18, 61, 50, .06);
    }

    .detail-admin-description h5 {
        margin: 0 0 16px;
        color: #123d32;
        font-size: 19px;
        font-weight: 800;
    }

    .detail-admin-description p {
        margin: 0;
        color: #666;
        font-size: 15px;
        line-height: 2;
        white-space: pre-line;
    }

    .detail-admin-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 35px;
    }

    .detail-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: 155px;
        padding: 14px 27px;
        border: 1px solid;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
    }

    .detail-btn-back {
        color: #123d32;
        background: transparent;
        border-color: #123d32;
    }

    .detail-btn-back:hover {
        color: #fff;
        background: #123d32;
        border-color: #123d32;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(18, 61, 50, .18);
    }

    .detail-btn-edit {
        color: #fff;
        background: #b3955d;
        border-color: #b3955d;
    }

    .detail-btn-edit:hover {
        color: #b3955d;
        background: #fff;
        border-color: #b3955d;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(179, 149, 93, .18);
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .detail-admin-section {
            padding: 30px 20px 50px;
        }

        .detail-admin-header {
            margin-bottom: 25px;
        }

        .detail-admin-header h1 {
            font-size: 29px;
        }

        .detail-admin-image-wrapper {
            height: 280px;
        }

        .detail-admin-content {
            padding: 30px 25px;
        }

        .detail-admin-title {
            font-size: 25px;
        }

        .detail-admin-badge {
            margin-bottom: 25px;
        }

        .detail-admin-grid {
            grid-template-columns: 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .detail-admin-item {
            min-height: auto;
            padding: 23px;
            border-radius: 20px;
        }

        .detail-admin-description {
            padding: 25px;
            border-radius: 20px;
        }

        .detail-admin-actions {
            gap: 12px;
            margin-top: 28px;
        }

        .detail-admin-actions .detail-action-btn {
            flex: 1;
            min-width: 0;
        }
    }

    @media (max-width: 480px) {
        .detail-admin-section {
            padding: 25px 14px 40px;
        }

        .detail-admin-content {
            padding: 25px 18px;
        }

        .detail-admin-image-wrapper {
            height: 230px;
        }

        .detail-admin-title {
            font-size: 22px;
        }

        .detail-admin-item {
            padding: 20px;
        }

        .detail-admin-description {
            padding: 21px;
        }

        .detail-admin-actions {
            flex-direction: column;
        }

        .detail-admin-actions .detail-action-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .detail-admin-header,
        .detail-admin-card {
            animation: none;
        }

        .detail-admin-card,
        .detail-admin-image,
        .detail-admin-item,
        .detail-admin-description,
        .detail-action-btn {
            transition: none;
        }
    }
</style>

<section class="detail-admin-section">
    <div class="container">

        <div class="detail-admin-header">
            <div>
                <span>Admin Panel</span>
                <h1>Detail Lapangan</h1>
            </div>
        </div>

        <div class="detail-admin-card">

            <div class="detail-admin-image-wrapper">
                @if ($lapangan->gambar)
                    <img
                        src="{{ asset('storage/' . $lapangan->gambar) }}"
                        alt="{{ $lapangan->nama_lapangan }}"
                        class="detail-admin-image"
                    >
                @else
                    <div class="detail-admin-no-image">
                        <i class="fas fa-image fa-3x mb-3"></i>
                        <p class="mb-0">Belum ada gambar lapangan</p>
                    </div>
                @endif
            </div>

            <div class="detail-admin-content">

                <h2 class="detail-admin-title">
                    {{ $lapangan->nama_lapangan }}
                </h2>

                <div class="detail-admin-code">
                    ID LAPANGAN: {{ $lapangan->kode_lapangan }}
                </div>

                @if ($lapangan->kondisi === 'Baik')
                    <span class="detail-admin-badge badge-baik">
                        <i class="fas fa-check-circle me-2"></i>
                        Baik
                    </span>
                @elseif ($lapangan->kondisi === 'Perlu Perawatan')
                    <span class="detail-admin-badge badge-perawatan">
                        <i class="fas fa-tools me-2"></i>
                        Perlu Perawatan
                    </span>
                @else
                    <span class="detail-admin-badge badge-rusak">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Rusak
                    </span>
                @endif

                <div class="detail-admin-grid">

                    <div class="detail-admin-item">
                        <span>Jenis Lapangan</span>
                        <strong>{{ $lapangan->jenis }}</strong>
                    </div>

                    <div class="detail-admin-item">
                        <span>Harga Per Jam</span>
                        <strong>
                            Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="detail-admin-item">
                        <span>Lokasi</span>
                        <strong>{{ $lapangan->lokasi }}</strong>
                    </div>

                    <div class="detail-admin-item">
                        <span>Kondisi Lapangan</span>
                        <strong>{{ $lapangan->kondisi }}</strong>
                    </div>

                </div>

                <div class="detail-admin-description">
                    <h5>Deskripsi Lapangan</h5>
                    <p>{{ $lapangan->deskripsi }}</p>
                </div>

                <div class="detail-admin-actions">

                    <a href="{{ route('admin.lapangan.index') }}" class="detail-action-btn detail-btn-back">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('admin.lapangan.edit', $lapangan->id) }}" class="detail-action-btn detail-btn-edit">
                        <i class="fas fa-edit"></i>
                        Edit Lapangan
                    </a>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection