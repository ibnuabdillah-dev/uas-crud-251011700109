<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemesanan Nakula Padel Court</title>

    <style>
        @page {
            margin: 30px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #26352e;
            font-size: 10px;
        }

        .header {
            border-bottom: 3px solid #c6a66b;
            padding-bottom: 15px;
            margin-bottom: 22px;
        }

        .brand {
            margin-bottom: 5px;
        }

        .brand img {
            width: 180px;
            height: 65px;
            object-fit: contain;
            object-position: left center;
        }

        .subtitle {
            color: #89928c;
            font-size: 10px;
        }

        .report-title {
            text-align: center;
            margin: 25px 0 20px;
        }

        .report-title h2 {
            color: #102b24;
            font-size: 19px;
            margin: 0 0 8px;
        }

        .report-title p {
            color: #89928c;
            font-size: 11px;
            margin: 0;
        }

        .summary-title {
            color: #102b24;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        .summary-table td {
            width: 20%;
            border: 1px solid #eaece7;
            padding: 12px 8px;
            text-align: center;
        }

        .summary-label {
            display: block;
            color: #89928c;
            font-size: 9px;
            margin-bottom: 7px;
        }

        .summary-value {
            display: block;
            color: #102b24;
            font-size: 17px;
            font-weight: bold;
        }

        .revenue-box {
            background: #102b24;
            color: #ffffff;
            padding: 14px 16px;
            margin-bottom: 22px;
        }

        .revenue-label {
            color: #e7c98e;
            font-size: 10px;
            margin-bottom: 6px;
        }

        .revenue-value {
            color: #ffffff;
            font-size: 19px;
            font-weight: bold;
        }

        .table-title {
            color: #102b24;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .booking-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .booking-table thead th {
            background: #102b24;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            padding: 10px 5px;
            text-align: left;
            border: 1px solid #102b24;
        }

        .booking-table tbody td {
            padding: 9px 5px;
            border: 1px solid #eaece7;
            font-size: 8px;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        .booking-table tbody tr:nth-child(even) {
            background: #f7f8f5;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .court-code {
            color: #987943;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            font-weight: bold;
        }

        .status-menunggu {
            color: #b17b23;
        }

        .status-dikonfirmasi {
            color: #4776b9;
        }

        .status-selesai {
            color: #33845a;
        }

        .status-dibatalkan {
            color: #c65a5a;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #89928c;
        }

        .footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #eaece7;
            color: #89928c;
            font-size: 9px;
            text-align: center;
        }

        .signature {
            margin-top: 35px;
            width: 100%;
            border-collapse: collapse;
        }

        .signature td {
            width: 100%;
            text-align: right;
            padding-right: 0;
            font-size: 10px;
            vertical-align: top;
        }

        .signature-space {
            height: 55px;
        }
    </style>
</head>

<body>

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

        $namaBulan = $daftarBulan[(int) $bulan] ?? 'Tidak Diketahui';
    @endphp

    <div class="header">
        <div class="brand">
            <img
                src="{{ public_path('storage/images/logo2.png') }}"
                alt="Nakula Padel Court"
            >
        </div>

        <div class="subtitle">
            Laporan Administrasi dan Rekapitulasi Pemesanan Lapangan
        </div>
    </div>

    <div class="report-title">
        <h2>LAPORAN PEMESANAN LAPANGAN BULANAN</h2>
        <p>Periode {{ $namaBulan }} {{ $tahun }}</p>
    </div>

    <div class="summary-title">
        Ringkasan Pemesanan
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Total Pemesanan</span>
                <span class="summary-value">{{ $totalBooking }}</span>
            </td>
            <td>
                <span class="summary-label">Menunggu</span>
                <span class="summary-value">{{ $totalMenunggu }}</span>
            </td>
            <td>
                <span class="summary-label">Dikonfirmasi</span>
                <span class="summary-value">{{ $totalDikonfirmasi }}</span>
            </td>
            <td>
                <span class="summary-label">Selesai</span>
                <span class="summary-value">{{ $totalSelesai }}</span>
            </td>
            <td>
                <span class="summary-label">Dibatalkan</span>
                <span class="summary-value">{{ $totalDibatalkan }}</span>
            </td>
        </tr>
    </table>

    <div class="revenue-box">
        <div class="revenue-label">TOTAL PEMASUKAN</div>
        <div class="revenue-value">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
    </div>

    <div class="table-title">
        Rincian Data Pemesanan
    </div>

    <table class="booking-table">
        <thead>
            <tr>
                <th width="4%" class="text-center">No.</th>
                <th width="17%">Nama Penyewa</th>
                <th width="12%">ID Lapangan</th>
                <th width="14%">Lapangan</th>
                <th width="12%">Tanggal</th>
                <th width="14%">Waktu</th>
                <th width="15%">Total Harga</th>
                <th width="12%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pemesanans as $index => $pemesanan)
                @php
                    $statusClass = [
                        'Menunggu' => 'status-menunggu',
                        'Dikonfirmasi' => 'status-dikonfirmasi',
                        'Selesai' => 'status-selesai',
                        'Dibatalkan' => 'status-dibatalkan',
                    ][$pemesanan->status] ?? '';
                @endphp

                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>
                        {{ $pemesanan->penyewa->nama ?? '-' }}
                    </td>

                    <td class="court-code">
                        {{ $pemesanan->lapangan->kode_lapangan ?? '-' }}
                    </td>

                    <td>
                        {{ $pemesanan->lapangan->nama_lapangan ?? '-' }}
                    </td>

                    <td>
                        {{ $pemesanan->tanggal_sewa->format('d/m/Y') }}
                    </td>

                    <td class="text-center">
                        {{ substr($pemesanan->jam_mulai, 0, 5) }}
                        -
                        {{ substr($pemesanan->jam_selesai, 0, 5) }}
                    </td>

                    <td>
                        Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="status {{ $statusClass }}">
                        {{ $pemesanan->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada data pemesanan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td colspan="2">
                Mengetahui,
                <div class="signature-space"></div>
                <strong>Admin Nakula Padel Court</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem administrasi Nakula Padel Court.
    </div>

</body>
</html>