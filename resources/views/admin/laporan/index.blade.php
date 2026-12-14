@extends('admin.layouts.app')
@section('title', 'Laporan Pemesanan')
@section('page-title', 'Laporan Pemesanan')
@section('page-description', 'Rekapitulasi data pemesanan lapangan Nakula Padel Court.')

@php
    $daftarBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $namaBulan = $daftarBulan[(int) $bulan] ?? 'Bulan Tidak Diketahui';
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">

<style>
    .report-content {
        padding: 35px 40px 45px;
    }

    .page-heading {
        margin-bottom: 28px;
        animation: fadeUp .6s ease both;
    }

    .page-heading h2 {
        color: #102b24;
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .page-heading p {
        color: #89928c;
        font-size: 15px;
        margin: 0;
    }

    .filter-card {
        background: #fff;
        border: 1px solid #eaece7;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
        transition: box-shadow .3s ease;
    }

    .filter-card:hover {
        box-shadow: 0 10px 25px rgba(16, 43, 36, .06);
    }

    .filter-heading {
        margin-bottom: 20px;
    }

    .filter-heading h4 {
        color: #102b24;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .filter-heading p {
        color: #89928c;
        font-size: 14px;
        margin: 0;
    }

    .filter-group label {
        color: #26352e;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .filter-group .form-select {
        min-height: 46px;
        border: 1px solid #eaece7;
        border-radius: 9px;
        color: #26352e;
        font-size: 15px;
        box-shadow: none;
        transition: .25s ease;
    }

    .filter-group .form-select:focus {
        border-color: #c6a66b;
        box-shadow: 0 0 0 3px rgba(198, 166, 107, .12);
    }

    .btn-filter,
    .btn-download {
        min-height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 22px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
        box-shadow: 0 3px 8px rgba(16, 43, 36, .08);
    }

    .btn-filter {
        background: #102b24;
        color: #fff;
        border: 1px solid #102b24;
    }

    .btn-filter:hover {
        background: #1c4035;
        color: #e7c98e;
        border-color: #c6a66b;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(16, 43, 36, .18);
    }

    .btn-download {
        background: #c6a66b;
        color: #102b24;
        border: 1px solid #c6a66b;
    }

    .btn-download:hover {
        background: #102b24;
        color: #e7c98e;
        border-color: #102b24;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(16, 43, 36, .18);
    }

    .btn-filter:active,
    .btn-download:active {
        transform: scale(.96);
    }

    .report-period {
        background: #102b24;
        border-radius: 15px;
        padding: 27px 30px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        position: relative;
        overflow: hidden;
        animation: fadeUp .7s ease both;
        animation-delay: .15s;
    }

    .report-period::after {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(198, 166, 107, .2);
        border-radius: 50%;
        right: -55px;
        top: -90px;
        transition: transform .5s ease;
    }

    .report-period:hover::after {
        transform: scale(1.15);
    }

    .report-period span {
        display: block;
        color: #c6a66b;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .report-period h3 {
        color: #fff;
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        font-weight: 700;
        margin: 0;
    }

    .report-period p {
        color: #a9b6ad;
        font-size: 14px;
        margin: 8px 0 0;
    }

    .period-icon {
        width: 62px;
        height: 62px;
        background: rgba(198, 166, 107, .15);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e7c98e;
        font-size: 27px;
        flex-shrink: 0;
        z-index: 1;
        transition: transform .3s ease;
    }

    .report-period:hover .period-icon {
        transform: rotate(-8deg) scale(1.08);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #eaece7;
        border-radius: 13px;
        padding: 20px;
        min-width: 0;
        animation: fadeUp .7s ease both;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .stat-card:nth-child(1) {
        animation-delay: .1s;
    }

    .stat-card:nth-child(2) {
        animation-delay: .17s;
    }

    .stat-card:nth-child(3) {
        animation-delay: .24s;
    }

    .stat-card:nth-child(4) {
        animation-delay: .31s;
    }

    .stat-card:nth-child(5) {
        animation-delay: .38s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(16, 43, 36, .08);
    }

    .stat-card .stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 15px;
        transition: transform .3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(-5deg);
    }

    .stat-card span {
        display: block;
        color: #89928c;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .stat-card h3 {
        color: #102b24;
        font-size: 27px;
        font-weight: 800;
        margin: 0;
    }

    .stat-card small {
        display: block;
        color: #89928c;
        font-size: 12px;
        margin-top: 5px;
    }

    .icon-total {
        background: #edf1ee;
        color: #102b24;
    }

    .icon-waiting {
        background: #fff4df;
        color: #c18a2e;
    }

    .icon-confirmed {
        background: #e9f1ff;
        color: #4776b9;
    }

    .icon-finished {
        background: #e6f4ec;
        color: #33845a;
    }

    .icon-cancelled {
        background: #fdecec;
        color: #c65a5a;
    }

    .revenue-card {
        background: #fff;
        border: 1px solid #eaece7;
        border-radius: 13px;
        padding: 24px 27px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        animation: fadeUp .8s ease both;
        animation-delay: .3s;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .revenue-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(16, 43, 36, .07);
    }

    .revenue-card span {
        color: #89928c;
        font-size: 14px;
        font-weight: 700;
    }

    .revenue-card h2 {
        color: #102b24;
        font-size: 32px;
        font-weight: 800;
        margin: 8px 0 5px;
    }

    .revenue-card p {
        color: #89928c;
        font-size: 14px;
        margin: 0;
    }

    .revenue-icon {
        width: 55px;
        height: 55px;
        border-radius: 13px;
        background: #e6f4ec;
        color: #33845a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        flex-shrink: 0;
        transition: transform .3s ease;
    }

    .revenue-card:hover .revenue-icon {
        transform: scale(1.1) rotate(-5deg);
    }

    .table-card {
        background: #fff;
        border: 1px solid #eaece7;
        border-radius: 15px;
        overflow: hidden;
        animation: fadeUp .8s ease both;
        animation-delay: .35s;
        transition: box-shadow .3s ease;
    }

    .table-card:hover {
        box-shadow: 0 12px 30px rgba(16, 43, 36, .06);
    }

    .table-heading {
        padding: 24px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #eaece7;
    }

    .table-heading h4 {
        color: #102b24;
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .table-heading p {
        color: #89928c;
        font-size: 14px;
        margin: 0;
    }

    .booking-count {
        background: #edf1ee;
        color: #102b24;
        border-radius: 30px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        margin-bottom: 0 !important;
    }

    .report-table thead th {
        background: #f7f8f5;
        color: #89928c;
        font-size: 13px;
        font-weight: 800;
        padding: 16px 20px;
        border-bottom: 1px solid #eaece7;
    }

    .report-table tbody td {
        color: #26352e;
        font-size: 14px;
        padding: 17px 20px;
        border-bottom: 1px solid #f0f1ed;
        vertical-align: middle;
    }

    .report-table tbody tr {
        transition: background .25s ease;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .report-table tbody tr:hover {
        background: #fbfcfa;
    }

    .customer-name {
        color: #102b24;
        font-weight: 700;
    }

    .customer-phone {
        display: block;
        color: #89928c;
        font-size: 12px;
        margin-top: 4px;
    }

    .court-name {
        font-weight: 700;
        color: #26352e;
    }

    .price-text {
        color: #102b24;
        font-weight: 800;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 30px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 800;
    }

    .status-menunggu {
        background: #fff4df;
        color: #b17b23;
    }

    .status-dikonfirmasi {
        background: #e9f1ff;
        color: #4776b9;
    }

    .status-selesai {
        background: #e6f4ec;
        color: #33845a;
    }

    .status-dibatalkan {
        background: #fdecec;
        color: #c65a5a;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-state i {
        display: block;
        color: #c6a66b;
        font-size: 43px;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        color: #102b24;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #89928c;
        font-size: 14px;
        margin: 0;
    }

    .table-footer {
        padding: 17px 25px;
        border-top: 1px solid #eaece7;
        color: #89928c;
        font-size: 13px;
    }

    .dt-container {
        padding: 20px 25px;
        color: #26352e;
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
    }

    .dt-container .dt-length,
    .dt-container .dt-search {
        margin-bottom: 18px;
        color: #89928c;
        font-weight: 600;
    }

    .dt-container .dt-length select,
    .dt-container .dt-search input {
        border: 1px solid #eaece7;
        border-radius: 20px;
        padding: 7px 12px;
        color: #26352e;
        outline: none;
        margin: 0 6px;
        transition: .25s ease;
    }

    .dt-container .dt-search input:focus,
    .dt-container .dt-length select:focus {
        border-color: #c6a66b;
        box-shadow: 0 0 0 3px rgba(198, 166, 107, .12);
    }

    .dt-container .dt-paging {
        margin-top: 15px;
    }

    .dt-container .dt-paging .dt-paging-button {
        border: none !important;
        border-radius: 30px !important;
        padding: 7px 12px !important;
        margin: 2px !important;
        color: #102b24 !important;
        background: transparent !important;
        transition: all .25s ease;
    }

    .dt-container .dt-paging .dt-paging-button:hover {
        background: #edf1ee !important;
        color: #102b24 !important;
        transform: translateY(-1px);
    }

    .dt-container .dt-paging .dt-paging-button.current {
        background: #102b24 !important;
        color: #e7c98e !important;
        border: none !important;
    }

    .dt-container .dt-paging .dt-paging-button.disabled {
        opacity: .4;
        cursor: not-allowed !important;
    }

    .dt-container .dt-info {
        color: #89928c;
        padding-top: 10px;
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

    @media(max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width: 991px) {
        .report-content {
            padding: 30px 22px;
        }
    }

    @media(max-width: 650px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .report-period {
            padding: 23px;
        }

        .report-period h3 {
            font-size: 25px;
        }

        .revenue-card h2 {
            font-size: 26px;
        }

        .filter-card {
            padding: 20px;
        }

        .table-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .dt-container {
            padding: 15px;
        }

        .dt-container .dt-layout-row {
            gap: 12px;
        }
    }

    @media(max-width: 400px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .period-icon {
            width: 48px;
            height: 48px;
            font-size: 21px;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        .page-heading,
        .filter-card,
        .report-period,
        .stat-card,
        .revenue-card,
        .table-card {
            animation: none;
            transition: none;
        }

        .stat-card:hover,
        .stat-card:hover .stat-icon,
        .revenue-card:hover,
        .revenue-card:hover .revenue-icon,
        .report-period:hover .period-icon {
            transform: none;
        }
    }
</style>
@endpush

@section('content')

<div class="report-content">

    <div class="page-heading">
        <h2>Laporan Pemesanan Bulanan</h2>
        <p>Kelola dan pantau seluruh rekapitulasi pemesanan lapangan.</p>
    </div>

    <div class="filter-card">
        <div class="filter-heading">
            <h4>Filter Laporan</h4>
            <p>Pilih bulan dan tahun untuk melihat laporan pemesanan.</p>
        </div>

        <form action="{{ route('admin.laporan.index') }}" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <div class="filter-group">
                        <label for="bulan">Bulan</label>
                        <select name="bulan" id="bulan" class="form-select">
                            @foreach($daftarBulan as $nomor => $nama)
                                <option value="{{ $nomor }}" {{ (int) $bulan === $nomor ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="filter-group">
                        <label for="tahun">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select">
                            @for($tahunPilihan = date('Y'); $tahunPilihan >= 2020; $tahunPilihan--)
                                <option value="{{ $tahunPilihan }}" {{ (int) $tahun === $tahunPilihan ? 'selected' : '' }}>
                                    {{ $tahunPilihan }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn-filter flex-grow-1">
                        <i class="bi bi-funnel"></i>
                        Tampilkan
                    </button>

                    <a href="{{ route('admin.laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                       class="btn-download flex-grow-1">
                        <i class="bi bi-file-earmark-pdf"></i>
                        Unduh PDF
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="report-period">
        <div>
            <span>Periode Laporan</span>
            <h3>{{ $namaBulan }} {{ $tahun }}</h3>
            <p>Ringkasan aktivitas pemesanan Nakula Padel Court.</p>
        </div>

        <div class="period-icon">
            <i class="bi bi-calendar2-check"></i>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon icon-total">
                <i class="bi bi-receipt"></i>
            </div>
            <span>Total Pemesanan</span>
            <h3>{{ $totalBooking }}</h3>
            <small>Seluruh pemesanan</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-waiting">
                <i class="bi bi-clock-history"></i>
            </div>
            <span>Menunggu</span>
            <h3>{{ $totalMenunggu }}</h3>
            <small>Belum dikonfirmasi</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-confirmed">
                <i class="bi bi-check2-circle"></i>
            </div>
            <span>Dikonfirmasi</span>
            <h3>{{ $totalDikonfirmasi }}</h3>
            <small>Sudah dikonfirmasi</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-finished">
                <i class="bi bi-check-circle"></i>
            </div>
            <span>Selesai</span>
            <h3>{{ $totalSelesai }}</h3>
            <small>Pemesanan selesai</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-cancelled">
                <i class="bi bi-x-circle"></i>
            </div>
            <span>Dibatalkan</span>
            <h3>{{ $totalDibatalkan }}</h3>
            <small>Pemesanan dibatalkan</small>
        </div>
    </div>

    <div class="revenue-card">
        <div>
            <span>Total Pemasukan</span>
            <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            <p>Pemasukan dari pemesanan dengan status selesai pada periode ini.</p>
        </div>

        <div class="revenue-icon">
            <i class="bi bi-wallet2"></i>
        </div>
    </div>

    <div class="table-card">
        <div class="table-heading">
            <div>
                <h4>Rincian Pemesanan</h4>
                <p>Daftar pemesanan lapangan pada {{ $namaBulan }} {{ $tahun }}.</p>
            </div>

            <div class="booking-count">
                {{ $totalBooking }} Pemesanan
            </div>
        </div>

        <div class="table-responsive">
            <table id="laporanTable" class="report-table w-100">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penyewa</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pemesanans as $index => $pemesanan)
                        @php
                            $statusClass = [
                                'Menunggu' => 'status-menunggu',
                                'Dikonfirmasi' => 'status-dikonfirmasi',
                                'Selesai' => 'status-selesai',
                                'Dibatalkan' => 'status-dibatalkan',
                            ][$pemesanan->status] ?? 'status-menunggu';
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="customer-name">
                                    {{ $pemesanan->penyewa->nama ?? '-' }}
                                </span>
                                <span class="customer-phone">
                                    {{ $pemesanan->penyewa->no_telepon ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="court-name">
                                    {{ $pemesanan->lapangan->nama ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $pemesanan->tanggal_sewa->format('d/m/Y') }}</td>

                            <td>
                                {{ substr($pemesanan->jam_mulai, 0, 5) }}
                                -
                                {{ substr($pemesanan->jam_selesai, 0, 5) }}
                            </td>

                            <td>
                                <span class="price-text">
                                    Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $pemesanan->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($totalBooking === 0)
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5>Belum Ada Data Pemesanan</h5>
                    <p>Tidak ditemukan pemesanan pada periode {{ $namaBulan }} {{ $tahun }}.</p>
                </div>
            @endif
        </div>

        <div class="table-footer">
            Menampilkan {{ $totalBooking }} data pemesanan pada periode {{ $namaBulan }} {{ $tahun }}.
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.querySelector('#laporanTable');

        if (table && table.querySelector('tbody tr')) {
            new DataTable('#laporanTable', {
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                searching: true,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data yang ditampilkan',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data pemesanan',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        }
    });
</script>
@endpush