@extends('admin.layouts.app')
@section('title', 'Tambah Foto | Admin Nakula Padel Court')
@section('page-title', 'Tambah Foto')
@section('page-description', 'Panel Administrasi Nakula Padel Court')

@push('styles')
<style>
    .content-wrapper {
        width: 100%;
        padding: 35px 40px;
        animation: fadeIn .6s ease;
    }

    .page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
    }

    .page-heading h2 {
        margin: 0 0 7px;
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        font-weight: 700;
    }

    .page-heading p {
        margin: 0;
        color: #87918b;
        font-size: 15px;
    }

    .form-card {
        width: 100%;
        max-width: none;
        padding: 42px;
        border: 1px solid #edf0ed;
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 8px 30px rgba(16, 43, 36, .05);
        transition: all .35s ease;
    }

    .form-card:hover {
        box-shadow: 0 12px 35px rgba(16, 43, 36, .09);
    }

    .form-card-header {
        display: flex;
        align-items: center;
        margin-bottom: 34px;
        padding-bottom: 25px;
        border-bottom: 1px solid #edf0ed;
    }

    .form-card-header h4 {
        margin: 0 0 9px;
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        font-weight: 700;
    }

    .form-card-header p {
        margin: 0;
        color: #929b95;
        font-size: 15px;
        line-height: 1.7;
    }

    .form-group {
        margin-bottom: 27px;
    }

    .form-group label {
        display: block;
        margin-bottom: 11px;
        color: var(--forest);
        font-size: 16px;
        font-weight: 700;
    }

    .form-group label span {
        color: #dc5555;
    }

    .form-control-custom {
        display: block;
        width: 100%;
        padding: 15px 18px;
        border: 1px solid #e1e7e2;
        border-radius: 12px;
        outline: none;
        background: #fbfcfb;
        color: var(--forest);
        font-family: 'DM Sans', sans-serif;
        font-size: 15px;
        transition: all .3s ease;
    }

    .form-control-custom:focus {
        border-color: var(--gold);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(198, 166, 107, .12);
    }

    .form-control-custom::placeholder {
        color: #aab2ac;
        font-size: 15px;
    }

    textarea.form-control-custom {
        min-height: 150px;
        resize: vertical;
    }

    .image-upload-wrapper {
        position: relative;
        padding: 35px 25px;
        border: 2px dashed #dce4dd;
        border-radius: 16px;
        background: #fbfcfb;
        text-align: center;
        transition: all .3s ease;
    }

    .image-upload-wrapper:hover {
        border-color: var(--gold);
        background: rgba(198, 166, 107, .05);
    }

    .upload-icon {
        margin-bottom: 14px;
        color: var(--gold);
        font-size: 42px;
    }

    .image-upload-wrapper h5 {
        margin-bottom: 9px;
        color: var(--forest);
        font-size: 17px;
        font-weight: 700;
    }

    .image-upload-wrapper p {
        margin-bottom: 20px;
        color: #929b95;
        font-size: 14px;
    }

    .file-input {
        width: 100%;
        max-width: 380px;
        padding: 10px;
        border: 1px solid #e1e7e2;
        border-radius: 10px;
        background: #fff;
        color: #68736c;
        font-size: 13px;
    }

    .file-input::file-selector-button {
        margin-right: 12px;
        padding: 9px 16px;
        border: none;
        border-radius: 30px;
        background: var(--forest);
        color: var(--gold-light);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s ease;
    }

    .file-input::file-selector-button:hover {
        background: var(--gold);
        color: var(--forest);
    }

    .image-preview-container {
        display: none;
        margin-top: 25px;
        animation: fadeIn .4s ease;
    }

    .image-preview-container img {
        width: 100%;
        max-width: 350px;
        max-height: 260px;
        border: 4px solid #fff;
        border-radius: 14px;
        object-fit: cover;
        box-shadow: 0 5px 20px rgba(16, 43, 36, .12);
    }

    .preview-label {
        margin-bottom: 12px;
        color: var(--forest);
        font-size: 14px;
        font-weight: 700;
    }

    .form-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-top: 35px;
        padding-top: 27px;
        border-top: 1px solid #edf0ed;
    }

    .btn-submit,
    .btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 48px;
        padding: 12px 27px;
        border-radius: 50px !important;
        font-family: 'DM Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .35s ease;
    }

    .btn-submit {
        border: 1px solid var(--forest);
        background: var(--forest);
        color: var(--gold-light);
        box-shadow: 0 4px 12px rgba(16, 43, 36, .12);
    }

    .btn-submit:hover {
        border-color: var(--gold);
        background: var(--gold);
        color: var(--forest);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(198, 166, 107, .25);
    }

    .btn-back {
        border: 1px solid #d8ded9;
        background: #fff;
        color: var(--forest);
    }

    .btn-back:hover {
        border-color: var(--forest);
        background: var(--forest);
        color: var(--gold-light);
        transform: translateY(-3px);
    }

    .btn-submit i,
    .btn-back i {
        transition: transform .35s ease;
    }

    .btn-submit:hover i {
        transform: translateX(3px);
    }

    .btn-back:hover i {
        transform: translateX(-3px);
    }

    .btn-submit:active,
    .btn-back:active {
        transform: scale(.97);
    }

    .alert-custom {
        border: none;
        border-radius: 12px;
        font-size: 14px;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .content-wrapper {
            padding: 25px 18px;
        }

        .page-heading h2 {
            font-size: 26px;
        }

        .form-card {
            padding: 28px 22px;
        }

        .form-card-header h4 {
            font-size: 23px;
        }

        .form-card-header p {
            font-size: 14px;
        }

        .image-upload-wrapper {
            padding: 25px 15px;
        }
    }

    @media (max-width: 480px) {
        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-submit,
        .btn-back {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">

    <div class="page-heading">
        <div>
            <h2>Tambah Foto</h2>
            <p>Tambahkan foto baru ke dalam galeri Nakula Padel Court.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
            <strong><i class="bi bi-exclamation-circle-fill me-2"></i>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="form-card">

        <div class="form-card-header">
            <div>
                <h4>Informasi Foto</h4>
                <p>Lengkapi informasi foto yang ingin ditambahkan ke galeri Nakula Padel Court.</p>
            </div>
        </div>

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="judul">Judul Foto <span>*</span></label>
                <input
                    type="text"
                    name="judul"
                    id="judul"
                    class="form-control-custom"
                    placeholder="Masukkan judul foto"
                    value="{{ old('judul') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Foto</label>
                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    class="form-control-custom"
                    placeholder="Masukkan deskripsi foto..."
                >{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="gambar">Upload Foto <span>*</span></label>

                <div class="image-upload-wrapper">
                    <div class="upload-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>

                    <h5>Pilih Foto Galeri</h5>
                    <p>Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2 MB.</p>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        class="file-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        required
                    >

                    <div class="image-preview-container" id="previewContainer">
                        <div class="preview-label">Preview Foto</div>
                        <img src="" alt="Preview Foto" id="imagePreview">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle"></i>
                    Simpan Foto
                </button>

                <a href="{{ route('admin.gallery.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('gambar');
        const previewContainer = document.getElementById('previewContainer');
        const imagePreview = document.getElementById('imagePreview');
        let previewUrl = null;

        fileInput.addEventListener('change', function () {
            const file = this.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (file && file.type.startsWith('image/')) {
                previewUrl = URL.createObjectURL(file);
                imagePreview.src = previewUrl;
                previewContainer.style.display = 'block';
            } else {
                imagePreview.src = '';
                previewContainer.style.display = 'none';
            }
        });
    });
</script>
@endpush