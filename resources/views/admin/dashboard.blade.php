@extends('admin.layouts.app')
@section('title', 'Dashboard Admin | Nakula Padel Court')
@section('page-title', 'Dashboard')
@section('page-description', 'Panel Administrasi Nakula Padel Court')

@push('styles')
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
        --border: #eaece7;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f7f8f5;
        font-family: 'DM Sans', sans-serif;
        color: var(--text);
    }

    .sidebar {
        width: 265px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background: var(--forest);
        padding: 30px 20px;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
    }

    .brand {
        padding: 0 12px 35px;
        border-bottom: 1px solid rgba(255,255,255,.1);
    }

    .brand h2 {
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        letter-spacing: 3px;
        color: var(--white);
        margin: 0;
    }

    .brand h2 span {
        color: var(--gold);
    }

    .brand p {
        color: #a9b6ad;
        font-size: 10px;
        letter-spacing: 2px;
        font-weight: 700;
        margin: 7px 0 0;
    }

    .menu-label {
        color: #80948a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.8px;
        margin: 32px 12px 14px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 15px;
        border-radius: 10px;
        text-decoration: none;
        color: #b7c3bc;
        font-size: 13px;
        font-weight: 600;
        transition: .25s ease;
    }

    .sidebar-menu a i {
        font-size: 17px;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
        background: rgba(198,166,107,.15);
        color: var(--gold-light);
    }

    .sidebar-menu a.disabled {
        color: #80948a;
        opacity: .55;
        cursor: not-allowed;
        pointer-events: none;
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,.1);
        padding-top: 20px;
    }

    .sidebar-bottom a {
        color: #b7c3bc;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .sidebar-bottom a:hover {
        color: var(--gold-light);
    }

    .sidebar-bottom button {
        transition: .25s ease;
    }

    .sidebar-bottom button:hover {
        color: var(--gold-light) !important;
    }

    .main-content {
        margin-left: 265px;
        min-height: 100vh;
    }

    .topbar {
        height: 85px;
        background: var(--white);
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 40px;
    }

    .topbar-title h5 {
        color: var(--forest);
        font-size: 19px;
        font-weight: 800;
        margin: 0;
    }

    .topbar-title p {
        color: var(--muted);
        font-size: 13px;
        margin: 5px 0 0;
    }

    .admin-profile {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .profile-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--forest);
        color: var(--gold-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .profile-info h6 {
        color: var(--forest);
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .profile-info span {
        color: var(--muted);
        font-size: 12px;
    }

    .content-wrapper {
        padding: 42px 40px;
    }

    .welcome-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
        animation: fadeUp .6s ease both;
    }

    .welcome-section h1 {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .welcome-section p {
        color: var(--muted);
        font-size: 15px;
        margin: 0;
    }

    .welcome-date {
        background: var(--cream);
        border: 1px solid #eee7d8;
        border-radius: 11px;
        padding: 13px 18px;
        color: var(--forest);
        font-size: 14px;
        font-weight: 700;
        white-space: nowrap;
        transition: .3s ease;
    }

    .welcome-date:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(16,43,36,.07);
    }

    .section-heading {
        margin: 38px 0 20px;
        animation: fadeUp .6s ease both;
    }

    .section-heading h5 {
        color: var(--forest);
        font-size: 22px;
        font-weight: 800;
        margin: 0;
    }

    .section-heading p {
        color: var(--muted);
        font-size: 14px;
        margin: 6px 0 0;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 25px;
        height: 100%;
        transition: transform .3s ease, box-shadow .3s ease;
        animation: fadeUp .65s ease both;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(16,43,36,.09);
    }

    .row > div:nth-child(1) .stat-card {
        animation-delay: .05s;
    }

    .row > div:nth-child(2) .stat-card {
        animation-delay: .12s;
    }

    .row > div:nth-child(3) .stat-card {
        animation-delay: .19s;
    }

    .row > div:nth-child(4) .stat-card {
        animation-delay: .26s;
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 23px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        transition: transform .3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08) rotate(-4deg);
    }

    .icon-total {
        background: #edf2ef;
        color: var(--forest);
    }

    .icon-good {
        background: #e7f4eb;
        color: #378452;
    }

    .icon-maintenance {
        background: #fff4df;
        color: #c28b32;
    }

    .icon-broken {
        background: #fae9e7;
        color: #c65c51;
    }

    .icon-tenant {
        background: #edf2ef;
        color: var(--forest);
    }

    .icon-booking {
        background: #e9eff8;
        color: #5276a6;
    }

    .icon-month {
        background: #fff4df;
        color: #c28b32;
    }

    .icon-income {
        background: #e7f4eb;
        color: #378452;
    }

    .stat-label {
        color: var(--muted);
        font-size: 15px;
        font-weight: 600;
    }

    .stat-value {
        color: var(--forest);
        font-size: 36px;
        font-weight: 800;
        margin-top: 9px;
        overflow-wrap: anywhere;
    }

    .stat-description {
        color: var(--muted);
        font-size: 12px;
        margin-top: 5px;
    }

    .chart-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 25px;
        height: 100%;
        transition: transform .3s ease, box-shadow .3s ease;
        animation: fadeUp .7s ease both;
    }

    .chart-card:nth-child(1) {
        animation-delay: .1s;
    }

    .chart-card:nth-child(2) {
        animation-delay: .2s;
    }

    .chart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(16,43,36,.07);
    }

    .chart-heading {
        margin-bottom: 25px;
    }

    .chart-heading h6 {
        color: var(--forest);
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .chart-heading p {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    .chart-container {
        position: relative;
        height: 310px;
        width: 100%;
    }

    .footer {
        color: var(--muted);
        font-size: 13px;
        text-align: center;
        padding: 35px 0 10px;
        animation: fadeUp .7s ease both;
        animation-delay: .35s;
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
        .sidebar {
            transform: translateX(-100%);
            transition: .3s ease;
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .topbar {
            padding: 0 22px;
        }

        .content-wrapper {
            padding: 30px 22px;
        }
    }

    @media (max-width: 576px) {
        .welcome-section {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .welcome-section h1 {
            font-size: 29px;
        }

        .profile-info {
            display: none;
        }

        .stat-value {
            font-size: 30px;
        }

        .section-heading h5 {
            font-size: 20px;
        }

        .chart-container {
            height: 250px;
        }

        .chart-card {
            padding: 18px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .welcome-section,
        .section-heading,
        .stat-card,
        .chart-card,
        .footer {
            animation: none;
        }

        .stat-card,
        .chart-card,
        .welcome-date,
        .stat-icon {
            transition: none;
        }
    }
</style>
@endpush

@section('content')

<div class="content-wrapper">

    <section class="welcome-section">
        <div>
            <h1>Selamat Datang, Admin!</h1>
            <p>Berikut ringkasan pengelolaan Nakula Padel Court.</p>
        </div>

        <div class="welcome-date">
            <i class="bi bi-calendar3 me-2"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </section>

    <div class="section-heading">
        <h5>Statistik Lapangan</h5>
        <p>Ringkasan jumlah dan kondisi seluruh lapangan.</p>
    </div>

    <section class="row g-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-total">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
                <div class="stat-label">Total Lapangan</div>
                <div class="stat-value">{{ $totalLapangan }}</div>
                <div class="stat-description">Seluruh lapangan terdaftar</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-good">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <div class="stat-label">Kondisi Baik</div>
                <div class="stat-value">{{ $lapanganBaik }}</div>
                <div class="stat-description">Lapangan siap digunakan</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-maintenance">
                        <i class="bi bi-tools"></i>
                    </div>
                </div>
                <div class="stat-label">Perlu Perawatan</div>
                <div class="stat-value">{{ $perluPerawatan }}</div>
                <div class="stat-description">Lapangan perlu diperiksa</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-broken">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                </div>
                <div class="stat-label">Lapangan Rusak</div>
                <div class="stat-value">{{ $lapanganRusak }}</div>
                <div class="stat-description">Lapangan dalam kondisi rusak</div>
            </div>
        </div>

    </section>

    <div class="section-heading">
        <h5>Statistik Penyewaan</h5>
        <p>Ringkasan data penyewa, pemesanan, dan pendapatan.</p>
    </div>

    <section class="row g-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-tenant">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <div class="stat-label">Total Penyewa</div>
                <div class="stat-value">{{ $totalPenyewa }}</div>
                <div class="stat-description">Seluruh penyewa terdaftar</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-booking">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-label">Total Pemesanan</div>
                <div class="stat-value">{{ $totalPemesanan }}</div>
                <div class="stat-description">Seluruh pemesanan tercatat</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-month">
                        <i class="bi bi-calendar-month"></i>
                    </div>
                </div>
                <div class="stat-label">Pemesanan Bulan Ini</div>
                <div class="stat-value">{{ $pemesananBulanIni }}</div>
                <div class="stat-description">Pemesanan pada bulan berjalan</div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon icon-income">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value" style="font-size:29px;">
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <div class="stat-description">Dari pemesanan yang selesai</div>
            </div>
        </div>

    </section>

    <div class="section-heading">
        <h5>Grafik Perkembangan</h5>
        <p>Perkembangan jumlah penyewa dan pemesanan selama tahun {{ now()->year }}.</p>
    </div>

    <section class="row g-4">

        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-heading">
                    <h6>Perkembangan Penyewa</h6>
                    <p>Jumlah penyewa baru setiap bulan.</p>
                </div>
                <div class="chart-container">
                    <canvas id="penyewaChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="chart-card">
                <div class="chart-heading">
                    <h6>Perkembangan Pemesanan</h6>
                    <p>Jumlah pemesanan setiap bulan.</p>
                </div>
                <div class="chart-container">
                    <canvas id="pemesananChart"></canvas>
                </div>
            </div>
        </div>

    </section>

    <div class="footer">
        &copy; {{ date('Y') }} Nakula Padel Court. All Rights Reserved.
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labelsBulan = @json($namaBulan);
    const dataPenyewa = @json($grafikPenyewa);
    const dataPemesanan = @json($grafikPemesanan);

    const konfigurasiDasar = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                    color: '#89928c',
                    font: {
                        family: 'DM Sans',
                        size: 12
                    }
                },
                grid: {
                    color: '#edf0eb'
                }
            },
            x: {
                ticks: {
                    color: '#89928c',
                    font: {
                        family: 'DM Sans',
                        size: 12
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    };

    new Chart(document.getElementById('penyewaChart'), {
        type: 'line',
        data: {
            labels: labelsBulan,
            datasets: [{
                label: 'Penyewa',
                data: dataPenyewa,
                borderColor: '#102b24',
                backgroundColor: 'rgba(16,43,36,.10)',
                fill: true,
                tension: .35,
                borderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#c6a66b',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2
            }]
        },
        options: konfigurasiDasar
    });

    new Chart(document.getElementById('pemesananChart'), {
        type: 'bar',
        data: {
            labels: labelsBulan,
            datasets: [{
                label: 'Pemesanan',
                data: dataPemesanan,
                backgroundColor: '#c6a66b',
                hoverBackgroundColor: '#a88950',
                borderRadius: 7,
                maxBarThickness: 35
            }]
        },
        options: konfigurasiDasar
    });
</script>
@endpush