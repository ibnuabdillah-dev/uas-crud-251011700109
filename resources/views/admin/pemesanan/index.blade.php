@extends('admin.layouts.app')
@section('title', 'Riwayat Booking | Admin Nakula Padel Court')
@section('page-title', 'Riwayat Booking')
@section('page-description', 'Kelola dan pantau seluruh pemesanan lapangan Nakula Padel Court')

@push('styles')
<style>
    .content-wrapper {
        padding: 42px 40px;
    }

    .page-heading {
        margin-bottom: 35px;
        animation: fadeUp .6s ease both;
    }

    .page-heading h1 {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
        color: var(--forest);
        margin-bottom: 9px;
    }

    .page-heading p {
        color: var(--muted);
        font-size: 15px;
        margin: 0;
    }

    .summary-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 25px;
        height: 100%;
        transition: .3s ease;
        animation: fadeUp .7s ease both;
    }

    .summary-card:nth-child(1) {
        animation-delay: .05s;
    }

    .summary-card:nth-child(2) {
        animation-delay: .12s;
    }

    .summary-card:nth-child(3) {
        animation-delay: .19s;
    }

    .summary-card:nth-child(4) {
        animation-delay: .26s;
    }

    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(16,43,36,.09);
    }

    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 20px;
        transition: transform .3s ease;
    }

    .summary-card:hover .summary-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .summary-card p {
        color: var(--muted);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .summary-card h3 {
        color: var(--forest);
        font-size: 32px;
        font-weight: 800;
        margin: 0;
    }

    .table-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 28px;
        margin-top: 30px;
        animation: fadeUp .8s ease both;
        animation-delay: .3s;
        transition: box-shadow .3s ease;
    }

    .table-card:hover {
        box-shadow: 0 12px 30px rgba(16,43,36,.06);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 23px;
    }

    .table-heading h5 {
        color: var(--forest);
        font-size: 20px;
        font-weight: 800;
        margin: 0;
    }

    .table-heading .text-muted {
        color: var(--muted) !important;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .booking-table {
        vertical-align: middle;
        margin-bottom: 0;
    }

    .booking-table thead th {
        background: #f8f9f6;
        color: #7b857e;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        padding: 15px 12px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .booking-table tbody td {
        padding: 16px 12px;
        font-size: 12px;
        border-bottom: 1px solid #f0f1ed;
        color: var(--text);
    }

    .booking-table tbody tr {
        transition: background .25s ease;
    }

    .booking-table tbody tr:hover {
        background: #fafbf9;
    }

    .booking-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customer-name {
        font-weight: 700;
        color: var(--forest);
    }

    .customer-phone {
        font-size: 11px;
        color: var(--muted);
        margin-top: 4px;
    }

    .court-name {
        font-weight: 700;
        color: var(--forest);
    }

    .status-select {
        min-width: 145px;
        padding: 9px 30px 9px 10px;
        border: 1px solid var(--border);
        border-radius: 7px;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        color: var(--forest);
        background-color: #fff;
        cursor: pointer;
        transition: .25s ease;
    }

    .status-select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(198,166,107,.15);
        outline: none;
    }

    .btn-save {
        background: var(--forest);
        color: var(--white);
        border: none;
        padding: 10px 15px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        cursor: pointer;
        transition: .25s ease;
    }

    .btn-save:hover {
        background: var(--gold);
        color: var(--forest);
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(198,166,107,.2);
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: var(--muted);
    }

    .empty-state i {
        font-size: 42px;
        color: #c9d0ca;
        display: block;
        margin-bottom: 15px;
    }

    .empty-state h6 {
        color: var(--forest);
        font-weight: 700;
    }

    .pagination {
        margin-top: 22px;
        justify-content: flex-end;
    }

    .page-link {
        color: var(--forest);
        font-size: 12px;
        transition: .25s ease;
    }

    .page-link:hover {
        color: var(--forest);
        background: var(--cream);
        border-color: var(--gold);
    }

    .page-item.active .page-link {
        background: var(--forest);
        border-color: var(--forest);
        color: var(--gold-light);
    }

    .alert {
        font-size: 13px;
        border-radius: 9px;
        animation: fadeUp .4s ease both;
    }

    .page-footer {
        color: var(--muted);
        font-size: 13px;
        text-align: center;
        padding: 35px 0 10px;
        animation: fadeUp .9s ease both;
        animation-delay: .4s;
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

    @media (max-width: 991px) {
        .content-wrapper {
            padding: 30px 22px;
        }

        .page-heading h1 {
            font-size: 32px;
        }
    }

    @media (max-width: 576px) {
        .content-wrapper {
            padding: 25px 15px;
        }

        .page-heading h1 {
            font-size: 29px;
        }

        .table-card {
            padding: 18px 14px;
        }

        .table-heading h5 {
            font-size: 18px;
        }

        .summary-card {
            padding: 20px;
        }

        .summary-card h3 {
            font-size: 28px;
        }

        .page-footer {
            padding: 25px 0 5px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .page-heading,
        .summary-card,
        .table-card,
        .alert,
        .page-footer {
            animation: none;
            transition: none;
        }

        .summary-card:hover,
        .summary-card:hover .summary-icon,
        .btn-save:hover {
            transform: none;
        }
    }
</style>
@endpush

@section('content')

<div class="content-wrapper">

    <div class="page-heading">
        <h1>Riwayat Booking</h1>
        <p>Kelola dan pantau seluruh pemesanan lapangan Nakula Padel Court.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon" style="background:#edf2ef;color:var(--forest);">
                    <i class="bi bi-calendar2-week"></i>
                </div>
                <p>Total Booking</p>
                <h3>{{ \App\Models\Pemesanan::count() }}</h3>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon" style="background:#fff4df;color:#c28b32;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <p>Menunggu</p>
                <h3>{{ \App\Models\Pemesanan::where('status', 'Menunggu')->count() }}</h3>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon" style="background:#e9eff8;color:#5276a6;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <p>Dikonfirmasi</p>
                <h3>{{ \App\Models\Pemesanan::where('status', 'Dikonfirmasi')->count() }}</h3>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="summary-icon" style="background:#e7f4eb;color:#378452;">
                    <i class="bi bi-flag"></i>
                </div>
                <p>Selesai</p>
                <h3>{{ \App\Models\Pemesanan::where('status', 'Selesai')->count() }}</h3>
            </div>
        </div>

    </div>

    <div class="table-card">

        <div class="table-heading">
            <h5>
                <i class="bi bi-list-ul me-2"></i>Daftar Pemesanan
            </h5>
            <span class="text-muted">{{ $pemesanans->total() }} data</span>
        </div>

        <div class="table-responsive">
            <table class="table booking-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Penyewa</th>
                        <th>Nama Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Harga</th>
                        <th>Status Booking</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pemesanans as $pemesanan)
                        <tr>
                            <td>#{{ $pemesanan->id }}</td>

                            <td>
                                <div class="customer-name">
                                    {{ $pemesanan->penyewa->nama }}
                                </div>
                                <div class="customer-phone">
                                    {{ $pemesanan->penyewa->no_telepon }}
                                </div>
                            </td>

                            <td>
                                <div class="court-name">
                                    {{ $pemesanan->lapangan->nama }}
                                </div>
                            </td>

                            <td>
                                {{ $pemesanan->tanggal_sewa->format('d M Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($pemesanan->jam_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($pemesanan->jam_selesai)->format('H:i') }}
                            </td>

                            <td>
                                <strong>
                                    Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <form action="{{ route('admin.pemesanan.update', $pemesanan) }}"
                                      method="POST"
                                      class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PUT')

                                    <select name="status" class="status-select">
                                        <option value="Menunggu" {{ $pemesanan->status === 'Menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>
                                        <option value="Dikonfirmasi" {{ $pemesanan->status === 'Dikonfirmasi' ? 'selected' : '' }}>
                                            Dikonfirmasi
                                        </option>
                                        <option value="Selesai" {{ $pemesanan->status === 'Selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                        <option value="Dibatalkan" {{ $pemesanan->status === 'Dibatalkan' ? 'selected' : '' }}>
                                            Dibatalkan
                                        </option>
                                    </select>

                                    <button type="submit" class="btn-save">
                                        <i class="bi bi-check-lg"></i>
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-calendar-x"></i>
                                    <h6>Belum Ada Booking</h6>
                                    <p class="mb-0">
                                        Data pemesanan akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pemesanans->links('pagination::bootstrap-5') }}

    </div>

    <div class="page-footer">
        &copy; {{ date('Y') }} Nakula Padel Court. All Rights Reserved.
    </div>

</div>

@endsection