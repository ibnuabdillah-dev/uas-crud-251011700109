@extends('admin.layouts.app')
@section('title', 'Galeri | Admin Nakula Padel Court')
@section('page-title', 'Galeri')
@section('page-description', 'Panel Administrasi Nakula Padel Court')

@push('styles')
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    .content-wrapper {
        padding: 42px 40px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
        animation: fadeUp .6s ease both;
    }

    .page-heading h1 {
        margin: 0 0 9px;
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
    }

    .page-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 15px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 11px 22px;
        border: 1px solid var(--forest);
        border-radius: 50px;
        background: var(--forest);
        color: var(--gold-light);
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: all .35s ease;
        box-shadow: 0 4px 12px rgba(16, 43, 36, .12);
    }

    .btn-add i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: var(--gold-light);
        font-size: 17px;
        line-height: 1;
        transition: transform .45s ease, color .35s ease;
    }

    .btn-add:hover {
        border-color: var(--gold);
        background: var(--gold);
        color: var(--forest);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(198, 166, 107, .25);
    }

    .btn-add:hover i {
        transform: rotate(90deg);
        background: transparent;
        color: var(--forest);
    }

    .btn-add:active {
        transform: translateY(-1px) scale(.97);
    }

    .table-card {
        padding: 28px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--white);
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .table-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(16, 43, 36, .07);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .table-heading h5 {
        margin: 0;
        color: var(--forest);
        font-size: 20px;
        font-weight: 800;
    }

    .table-heading p {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 14px;
    }

    .gallery-table {
        width: 100% !important;
        margin-bottom: 0;
        vertical-align: middle;
    }

    .gallery-table thead th {
        padding: 17px 14px;
        border-bottom: 1px solid var(--border);
        background: #f8f9f6;
        color: #69766e;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .gallery-table tbody td {
        padding: 17px 14px;
        border-bottom: 1px solid #f0f1ed;
        color: var(--text);
        font-size: 13px;
        vertical-align: middle;
    }

    .gallery-table tbody tr {
        transition: background .25s ease;
    }

    .gallery-table tbody tr:hover {
        background: #fafbf9;
    }

    .gallery-image {
        width: 100px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        background: var(--cream);
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .gallery-image:hover {
        transform: scale(1.06);
        box-shadow: 0 5px 14px rgba(16, 43, 36, .15);
    }

    .gallery-name {
        color: var(--forest);
        font-size: 13px;
        font-weight: 800;
    }

    .gallery-description {
        max-width: 300px;
        color: #78847c;
        font-size: 13px;
        line-height: 1.6;
    }

    .gallery-date {
        color: var(--text);
        font-size: 12px;
        white-space: nowrap;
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
        min-width: 65px;
        padding: 9px 12px;
        border: 1px solid;
        border-radius: 7px;
        background: white;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .25s ease;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
    }

    .btn-detail {
        border-color: #c8d9d0;
        color: #326b50;
    }

    .btn-edit {
        border-color: #e4d2ae;
        color: #a87927;
    }

    .btn-delete {
        border-color: #e8c5c1;
        color: #c65c51;
    }

    .btn-detail:hover {
        border-color: #326b50;
        background: #326b50;
        color: white;
    }

    .btn-edit:hover {
        border-color: #b17b23;
        background: #b17b23;
        color: white;
    }

    .btn-delete:hover {
        border-color: #c65c51;
        background: #c65c51;
        color: white;
    }

    .empty-state {
        padding: 55px 15px !important;
        text-align: center;
    }

    .empty-state i {
        display: block;
        margin-bottom: 15px;
        color: var(--gold);
        font-size: 45px;
    }

    .empty-state h6 {
        color: var(--forest);
        font-size: 16px;
        font-weight: 800;
    }

    .empty-state p {
        margin-bottom: 18px;
        color: var(--muted);
        font-size: 13px;
    }

    .alert {
        border-radius: 9px;
        font-size: 13px;
        animation: fadeUp .4s ease both;
    }

    .page-footer {
        color: var(--muted);
        font-size: 13px;
        text-align: center;
        padding: 35px 0 10px;
        animation: fadeUp .8s ease both;
        animation-delay: .2s;
    }

    .modal-content {
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }

    .modal-header {
        background: var(--forest);
        padding: 18px 24px;
    }

    .modal-title {
        color: white;
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 700;
    }

    .detail-image-wrapper {
        width: 100%;
        height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--cream);
        border-radius: 10px;
        overflow: hidden;
    }

    .detail-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .detail-label {
        color: var(--forest);
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .detail-value {
        color: #78847c;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .dataTables_wrapper {
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
    }

    .dataTables_wrapper .row {
        align-items: center;
        margin-top: 18px;
        margin-bottom: 18px;
    }

    .dataTables_wrapper label {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #69766e;
        font-size: 13px;
    }

    .dataTables_wrapper select,
    .dataTables_wrapper input {
        height: 42px;
        padding: 7px 11px;
        border: 1px solid #dfe4de;
        border-radius: 7px;
        outline: none;
        background: white;
        color: var(--text);
        font-family: inherit;
        font-size: 13px;
        box-shadow: none !important;
    }

    .dataTables_wrapper select:focus,
    .dataTables_wrapper input:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(198, 166, 107, .12) !important;
    }

    .dataTables_wrapper input {
        margin-left: 5px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 8px;
        color: var(--muted);
        font-size: 12px;
    }

    .dataTables_wrapper .pagination {
        gap: 6px;
    }

    .dataTables_wrapper .page-link {
        display: flex;
        min-width: 38px;
        height: 38px;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border: 1px solid #e1e6df;
        border-radius: 6px !important;
        background: white;
        color: var(--forest);
        font-size: 12px;
        line-height: 1;
        box-shadow: none;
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
    }

    @media (max-width: 768px) {
        .page-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-heading h1 {
            font-size: 30px;
        }

        .table-card {
            padding: 20px;
        }

        .dataTables_wrapper .row {
            gap: 12px;
        }
    }

    @media (max-width: 576px) {
        .content-wrapper {
            padding: 25px 15px;
        }

        .page-heading h1 {
            font-size: 27px;
        }

        .table-card {
            padding: 17px;
        }

        .table-heading h5 {
            font-size: 18px;
        }

        .dataTables_wrapper label {
            flex-wrap: wrap;
        }

        .page-footer {
            padding: 25px 0 5px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .page-heading,
        .alert,
        .table-card,
        .page-footer {
            animation: none;
            transition: none;
        }

        .gallery-image,
        .action-btn,
        .btn-add,
        .btn-add i {
            transition: none;
        }
    }
</style>
@endpush

@section('content')

<div class="content-wrapper">

    <div class="page-heading">
        <div>
            <h1>Galeri</h1>
            <p>Kelola dokumentasi foto dan aktivitas Nakula Padel Court.</p>
        </div>

        <a href="{{ route('admin.gallery.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Foto</span>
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

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="table-card">

        <div class="table-heading">
            <div>
                <h5>Daftar Foto Galeri</h5>
                <p>Seluruh dokumentasi yang tersimpan di sistem.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table id="galleryTable" class="table gallery-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Ditambahkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($galleries as $index => $gallery)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <img
                                    src="{{ asset('storage/' . $gallery->gambar) }}"
                                    alt="{{ $gallery->judul }}"
                                    class="gallery-image"
                                >
                            </td>

                            <td>
                                <span class="gallery-name">
                                    {{ $gallery->judul }}
                                </span>
                            </td>

                            <td>
                                <div class="gallery-description">
                                    {{ $gallery->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="gallery-date">
                                    {{ $gallery->created_at->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <div class="action-group">
                                    <button
                                        type="button"
                                        class="action-btn btn-detail"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal"
                                        data-image="{{ asset('storage/' . $gallery->gambar) }}"
                                        data-title="{{ $gallery->judul }}"
                                        data-description="{{ $gallery->deskripsi }}"
                                        data-date="{{ $gallery->created_at->format('d M Y') }}"
                                    >
                                        Detail
                                    </button>

                                    <a
                                        href="{{ route('admin.gallery.edit', $gallery->id) }}"
                                        class="action-btn btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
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
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-images"></i>
                                <h6>Belum Ada Foto Galeri</h6>
                                <p>Silakan tambahkan foto untuk mengisi galeri Nakula Padel Court.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <div class="page-footer">
        &copy; {{ date('Y') }} Nakula Padel Court. All Rights Reserved.
    </div>

</div>

<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Foto Galeri</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

                <div class="detail-image-wrapper mb-4">
                    <img id="detailImage" src="" alt="Foto Galeri">
                </div>

                <div class="mb-3">
                    <div class="detail-label">Judul Foto</div>
                    <p id="detailTitle" class="detail-value"></p>
                </div>

                <div class="mb-3">
                    <div class="detail-label">Deskripsi</div>
                    <p id="detailDescription" class="detail-value"></p>
                </div>

                <div>
                    <div class="detail-label">Tanggal Ditambahkan</div>
                    <p id="detailDate" class="detail-value"></p>
                </div>

            </div>

            <div class="modal-footer px-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('galleryTable');

        if (table && !table.querySelector('.empty-state')) {
            new DataTable('#galleryTable', {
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

        const detailModal = document.getElementById('detailModal');

        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            document.getElementById('detailImage').src = button.dataset.image;
            document.getElementById('detailTitle').textContent = button.dataset.title;
            document.getElementById('detailDescription').textContent = button.dataset.description || '-';
            document.getElementById('detailDate').textContent = button.dataset.date;
        });
    })
</script>
@endpush