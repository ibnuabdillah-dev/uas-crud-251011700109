@extends('admin.layouts.app')
@section('title', 'Data Lapangan | Nakula Padel Court')
@section('page-title', 'Data Lapangan')
@section('page-description', 'Panel Administrasi Nakula Padel Court')

@push('styles')
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    .content-wrapper {
        padding: 42px 45px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 25px;
        margin-bottom: 35px;
        animation: fadeUp .6s ease both;
    }

    .page-heading h1 {
        margin-bottom: 10px;
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
    }

    .page-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 16px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 11px;
        padding: 15px 28px;
        border: none;
        border-radius: 50px;
        background: linear-gradient(135deg, #244b38, #173a29);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 8px 20px rgba(31, 71, 50, .16);
        transition: all .3s ease;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #315f47, #244b38);
        color: var(--gold-light);
        transform: translateY(-4px);
        box-shadow: 0 13px 25px rgba(31, 71, 50, .23);
    }

    .btn-add i {
        font-size: 18px;
        transition: transform .3s ease;
    }

    .btn-add:hover i {
        transform: rotate(90deg);
    }

    .table-card {
        position: relative;
        padding: 35px;
        margin-bottom: 30px;
        border: 1px solid rgba(224, 230, 221, .8);
        border-radius: 28px;
        background: #fff;
        box-shadow: 0 12px 40px rgba(35, 57, 43, .055);
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .table-heading h5 {
        margin: 0;
        color: var(--forest);
        font-size: 24px;
        font-weight: 800;
    }

    .table-heading p {
        margin: 9px 0 0;
        color: var(--muted);
        font-size: 15px;
    }

    .table-responsive {
        overflow-x: auto;
        border-radius: 18px;
    }

    .table {
        width: 100% !important;
        margin-bottom: 0;
        vertical-align: middle;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table thead th {
        padding: 19px 16px;
        border: none;
        background: #f5f7f2;
        color: #59685e;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .4px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .table thead th:first-child {
        border-radius: 16px 0 0 16px;
    }

    .table thead th:last-child {
        border-radius: 0 16px 16px 0;
    }

    .table tbody td {
        padding: 20px 16px;
        border-bottom: 1px solid #edf0eb;
        background: #fff;
        color: var(--text);
        font-size: 14px;
        vertical-align: middle;
        transition: background .25s ease;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover td {
        background: #f9fbf7;
    }

    .court-id {
        color: var(--forest);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .court-image {
        width: 92px;
        height: 68px;
        border-radius: 15px;
        background: var(--cream);
        object-fit: cover;
        transition: all .3s ease;
    }

    .court-image:hover {
        transform: scale(1.06);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .12);
    }

    .court-name {
        color: var(--forest);
        font-size: 15px;
        font-weight: 800;
        white-space: nowrap;
    }

    .court-type {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 15px;
        border-radius: 50px;
        background: #f5f0e5;
        color: #987943;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .court-price {
        color: var(--forest);
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-good {
        background: #e7f4eb;
        color: #378452;
    }

    .status-maintenance {
        background: #fff4df;
        color: #a8751e;
    }

    .status-broken {
        background: #fae9e7;
        color: #c65c51;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .action-group form {
        margin: 0;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        padding: 9px 13px;
        border: 1px solid;
        border-radius: 50px;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .25s ease;
    }

    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, .08);
    }

    .btn-detail {
        border-color: #d3ded5;
        color: var(--forest);
    }

    .btn-edit {
        border-color: #ead8b5;
        color: #a87927;
    }

    .btn-delete {
        border-color: #edcfcb;
        color: #c65c51;
    }

    .btn-detail:hover {
        border-color: var(--forest);
        background: var(--forest);
        color: #fff;
    }

    .btn-edit:hover {
        border-color: #b17b23;
        background: #b17b23;
        color: #fff;
    }

    .btn-delete:hover {
        border-color: #c65c51;
        background: #c65c51;
        color: #fff;
    }

    .empty-state {
        padding: 65px 20px !important;
        border-radius: 20px;
        text-align: center;
    }

    .empty-state i {
        display: block;
        margin-bottom: 18px;
        color: var(--gold);
        font-size: 52px;
    }

    .empty-state h6 {
        color: var(--forest);
        font-size: 21px;
        font-weight: 800;
    }

    .empty-state p {
        margin-bottom: 0;
        color: var(--muted);
        font-size: 15px;
    }

    .alert {
        padding: 17px 21px;
        margin-bottom: 25px;
        border: none;
        border-radius: 16px;
        font-size: 15px;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        animation: fadeUp .4s ease both;
    }

    .footer {
        padding: 25px 0 10px;
        color: var(--muted);
        font-size: 13px;
        text-align: center;
    }

    .dataTables_wrapper {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
    }

    .dataTables_wrapper .row {
        align-items: center;
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .dataTables_wrapper label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #69766e;
        font-size: 14px;
    }

    .dataTables_wrapper select,
    .dataTables_wrapper input {
        height: 44px;
        padding: 9px 16px;
        border: 1px solid #e2e8df;
        border-radius: 50px;
        outline: none;
        background: #fff;
        color: var(--text);
        font-family: inherit;
        font-size: 14px;
        box-shadow: none !important;
        transition: all .25s ease;
    }

    .dataTables_wrapper select:focus,
    .dataTables_wrapper input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 4px rgba(198, 166, 107, .13) !important;
    }

    .dataTables_wrapper input {
        min-width: 190px;
        margin-left: 5px;
        padding-left: 18px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px;
        color: var(--muted);
        font-size: 13px;
    }

    .dataTables_wrapper .pagination {
        gap: 7px;
    }

    .dataTables_wrapper .page-link {
        display: flex;
        min-width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        padding: 8px 13px;
        border: 1px solid #e4e9e2;
        border-radius: 50px !important;
        background: #fff;
        color: var(--forest);
        font-size: 14px;
        line-height: 1;
        box-shadow: none;
        transition: all .25s ease;
    }

    .dataTables_wrapper .page-item.active .page-link {
        border-color: var(--forest);
        background: var(--forest);
        color: var(--gold-light);
    }

    .dataTables_wrapper .page-item.disabled .page-link {
        background: #f7f8f5;
        color: #b8c0ba;
    }

    .dataTables_wrapper .page-link:hover {
        border-color: var(--gold);
        background: var(--cream);
        color: var(--forest);
        transform: translateY(-2px);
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

    @media (max-width: 992px) {
        .content-wrapper {
            padding: 32px 25px;
        }

        .table-card {
            padding: 28px;
            border-radius: 25px;
        }
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 28px 20px;
        }

        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 32px;
        }

        .table-card {
            padding: 23px;
            border-radius: 22px;
        }

        .table-heading h5 {
            font-size: 21px;
        }

        .dataTables_wrapper .row {
            gap: 12px;
        }
    }

    @media (max-width: 576px) {
        .content-wrapper {
            padding: 22px 14px;
        }

        .page-heading h1 {
            font-size: 29px;
        }

        .page-heading p {
            font-size: 14px;
        }

        .btn-add {
            padding: 13px 22px;
            font-size: 14px;
        }

        .table-card {
            padding: 18px;
            border-radius: 20px;
        }

        .table-heading h5 {
            font-size: 19px;
        }

        .table-heading p {
            font-size: 14px;
        }

        .dataTables_wrapper label {
            flex-wrap: wrap;
        }

        .dataTables_wrapper input {
            min-width: 150px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">

    <div class="page-heading">
        <div>
            <h1>Data Lapangan</h1>
            <p>Informasi dan pengelolaan seluruh fasilitas lapangan.</p>
        </div>

        <a href="{{ route('admin.lapangan.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i>
            Tambah Lapangan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="table-card">
        <div class="table-heading">
            <div>
                <h5>Daftar Lapangan</h5>
                <p>Seluruh data lapangan yang tersimpan di sistem.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table id="lapanganTable" class="table w-100">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Lapangan</th>
                        <th>Gambar</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Harga Sewa</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lapangans as $index => $lapangan)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="court-id">
                                    {{ $lapangan->kode_lapangan }}
                                </span>
                            </td>

                            <td>
                                @if ($lapangan->gambar)
                                    <img
                                        src="{{ asset('storage/' . $lapangan->gambar) }}"
                                        alt="{{ $lapangan->nama_lapangan }}"
                                        class="court-image"
                                    >
                                @else
                                    <div class="court-image d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary fs-4"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="court-name">
                                    {{ $lapangan->nama_lapangan }}
                                </span>
                            </td>

                            <td>
                                <span class="court-type">
                                    {{ $lapangan->jenis }}
                                </span>
                            </td>

                            <td>{{ $lapangan->lokasi }}</td>

                            <td>
                                <span class="court-price">
                                    Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}/jam
                                </span>
                            </td>

                            <td>
                                @if ($lapangan->kondisi === 'Baik')
                                    <span class="status status-good">
                                        <i class="bi bi-check-circle"></i>
                                        Baik
                                    </span>
                                @elseif ($lapangan->kondisi === 'Perlu Perawatan')
                                    <span class="status status-maintenance">
                                        <i class="bi bi-tools"></i>
                                        Perlu Perawatan
                                    </span>
                                @else
                                    <span class="status status-broken">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Rusak
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    <a
                                        href="{{ route('admin.lapangan.show', $lapangan->id) }}"
                                        class="action-btn btn-detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.lapangan.edit', $lapangan->id) }}"
                                        class="action-btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.lapangan.destroy', $lapangan->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data lapangan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-btn btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="bi bi-building"></i>
                                <h6>Belum Ada Data Lapangan</h6>
                                <p>Silakan tambahkan data lapangan untuk mulai mengelola fasilitas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="footer">
        &copy; {{ date('Y') }} Nakula Padel Court. All Rights Reserved.
    </div>

</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('lapanganTable');

        if (table && !table.querySelector('.empty-state')) {
            new DataTable('#lapanganTable', {
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50],
                ordering: true,
                pagingType: 'simple_numbers',
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data tersedia',
                    zeroRecords: 'Data tidak ditemukan',
                    paginate: {
                        next: '>',
                        previous: '<'
                    }
                }
            });
        }
    });
</script>
@endpush