@extends('admin.layouts.app')
@section('title', 'Profil Perusahaan | Nakula Padel Court')
@section('page-title', 'Profil Perusahaan')
@section('page-description', 'Panel Administrasi Nakula Padel Court')

@push('styles')
<style>
    .content-wrapper {
        padding: 42px 45px;
    }

    .page-heading {
        margin-bottom: 38px;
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

    .form-card {
        position: relative;
        padding: 38px;
        margin-bottom: 25px;
        border: 1px solid rgba(224, 230, 221, .8);
        border-radius: 25px;
        background: #fff;
        box-shadow: 0 12px 40px rgba(35, 57, 43, .055);
        animation: fadeUp .7s ease both;
        animation-delay: .1s;
        transition: all .3s ease;
    }

    .form-card:nth-of-type(2) {
        animation-delay: .2s;
    }

    .form-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 40px rgba(35, 57, 43, .09);
    }

    .form-card h5 {
        margin-bottom: 10px;
        color: var(--forest);
        font-size: 23px;
        font-weight: 800;
    }

    .form-card .subtitle {
        margin-bottom: 30px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.7;
    }

    .form-label {
        margin-bottom: 12px;
        color: var(--text);
        font-size: 15px;
        font-weight: 700;
    }

    .form-control {
        padding: 14px 17px;
        border: 1px solid #e2e8df;
        border-radius: 10px;
        background: #fff;
        color: var(--text);
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        transition: all .25s ease;
        box-shadow: none;
    }

    .form-control:hover {
        border-color: #cbd5ca;
    }

    .form-control:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 4px rgba(198, 166, 107, .13);
    }

    textarea.form-control {
        min-height: 145px;
        resize: vertical;
        line-height: 1.8;
    }

    .form-text {
        margin-top: 9px;
        color: var(--muted);
        font-size: 13px;
    }

    .photo-preview {
        display: flex;
        width: 210px;
        height: 155px;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        overflow: hidden;
        border: 1px solid #e2e8df;
        border-radius: 15px;
        background: var(--cream);
        transition: all .3s ease;
    }

    .photo-preview:hover {
        border-color: var(--gold);
        transform: scale(1.04);
        box-shadow: 0 8px 20px rgba(35, 57, 43, .10);
    }

    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .photo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        color: var(--muted);
    }

    .photo-placeholder i {
        color: var(--gold);
        font-size: 42px;
    }

    .photo-placeholder span {
        font-size: 13px;
        font-weight: 600;
    }

    .photo-upload {
        max-width: 520px;
    }

    .form-actions {
        gap: 12px;
        animation: fadeUp .7s ease both;
        animation-delay: .3s;
    }

    .btn-save,
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 25px;
        border: 1px solid;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
    }

    .btn-save {
        border-color: var(--forest);
        background: linear-gradient(135deg, #244b38, #173a29);
        color: var(--gold-light);
        box-shadow: 0 7px 18px rgba(31, 71, 50, .13);
        cursor: pointer;
    }

    .btn-save:hover {
        border-color: var(--gold);
        background: var(--gold);
        color: var(--forest);
        transform: translateY(-4px);
        box-shadow: 0 12px 22px rgba(198, 166, 107, .23);
    }

    .btn-cancel {
        border-color: #e2e8df;
        background: #fff;
        color: var(--forest);
    }

    .btn-cancel:hover {
        border-color: var(--forest);
        background: var(--forest);
        color: #fff;
        transform: translateY(-4px);
        box-shadow: 0 8px 18px rgba(31, 71, 50, .12);
    }

    .alert {
        padding: 17px 21px;
        border: none;
        border-radius: 14px;
        font-size: 14px;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
        animation: fadeUp .4s ease both;
    }

    .page-footer {
        padding: 30px 0 10px;
        color: var(--muted);
        font-size: 13px;
        text-align: center;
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

    @media (max-width: 992px) {
        .content-wrapper {
            padding: 32px 25px;
        }

        .form-card {
            padding: 30px;
        }
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 28px 20px;
        }

        .page-heading h1 {
            font-size: 33px;
        }

        .form-card {
            padding: 25px;
            border-radius: 20px;
        }

        .form-card h5 {
            font-size: 21px;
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

        .form-card {
            padding: 20px;
            border-radius: 17px;
        }

        .form-card h5 {
            font-size: 19px;
        }

        .form-card .subtitle {
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
        }

        .form-control {
            font-size: 13px;
        }

        .photo-preview {
            width: 100%;
            max-width: 210px;
        }

        .btn-save,
        .btn-cancel {
            padding: 12px 19px;
            font-size: 12px;
        }

        .form-actions {
            gap: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">

    <section class="page-heading">
        <h1>Profil Perusahaan</h1>
        <p>Kelola informasi dan identitas Nakula Padel Court.</p>
    </section>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="form-card">
            <h5>Informasi Perusahaan</h5>
            <p class="subtitle">Informasi utama dan identitas yang akan ditampilkan pada website.</p>

            <div class="mb-4">
                <label class="form-label">Foto Profil Perusahaan</label>

                <div class="photo-preview">
                    @if($profile?->foto)
                        <img id="photoPreview" src="{{ asset('storage/' . $profile->foto) }}" alt="Foto Profil Perusahaan">
                    @else
                        <div class="photo-placeholder" id="photoPlaceholder">
                            <i class="bi bi-building"></i>
                            <span>Belum ada foto</span>
                        </div>
                        <img id="photoPreview" src="" alt="Preview Foto" style="display:none;">
                    @endif
                </div>

                <div class="photo-upload">
                    <input type="file" name="foto" id="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2 MB.</div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" class="form-control" value="{{ old('nama_perusahaan', $profile?->nama_perusahaan ?? 'Nakula Padel Court') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi Perusahaan</label>
                <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi', $profile?->deskripsi) }}</textarea>
                <div class="form-text">Tuliskan gambaran umum mengenai Nakula Padel Court.</div>
            </div>
        </section>

        <section class="form-card">
            <h5>Visi dan Misi</h5>
            <p class="subtitle">Jelaskan tujuan dan komitmen perusahaan.</p>

            <div class="mb-4">
                <label class="form-label">Visi Perusahaan</label>
                <textarea name="visi" class="form-control">{{ old('visi', $profile?->visi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Misi Perusahaan</label>
                <textarea name="misi" class="form-control">{{ old('misi', $profile?->misi) }}</textarea>
                <div class="form-text">Pisahkan setiap poin misi menggunakan baris baru.</div>
            </div>
        </section>

        <div class="d-flex justify-content-end flex-wrap form-actions">
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel">
                <i class="bi bi-arrow-left"></i>
                Batal
            </a>

            <button type="submit" class="btn-save">
                <i class="bi bi-check2-circle"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>

    <div class="page-footer">
        &copy; {{ date('Y') }} Nakula Padel Court. All Rights Reserved.
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');
        const placeholder = document.getElementById('photoPlaceholder');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        }
    });
</script>
@endpush