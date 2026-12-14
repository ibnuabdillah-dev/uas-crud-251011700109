@extends('admin.layouts.app')

@section('title', 'Edit Galeri | Nakula Padel Court')

@section('content')

<style>
    .gallery-edit-section {
        min-height: 85vh;
        padding: 50px 35px 80px;
        background: #f5f2e9;
    }

    .gallery-edit-section .container {
        max-width: 1150px;
        padding-right: 15px;
        padding-left: 15px;
    }

    .gallery-edit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 35px;
        animation: fadeDown .6s ease;
    }

    .gallery-edit-header span {
        color: #b3955d;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .gallery-edit-header h1 {
        margin: 10px 0 0;
        color: #123d32;
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
    }

    .gallery-edit-card {
        padding: 42px;
        background: #fff;
        border: 1px solid #e9e3d6;
        border-radius: 26px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .05);
        animation: fadeUp .7s ease;
        transition: box-shadow .35s ease;
    }

    .gallery-edit-card:hover {
        box-shadow: 0 14px 35px rgba(18, 61, 50, .10);
    }

    .gallery-form-group {
        margin-bottom: 30px;
    }

    .gallery-form-group label {
        display: block;
        margin-bottom: 12px;
        color: #123d32;
        font-size: 15px;
        font-weight: 700;
    }

    .gallery-form-control {
        width: 100%;
        padding: 15px 18px;
        color: #333;
        background: #faf9f5;
        border: 1px solid #e5dfd2;
        border-radius: 14px;
        outline: none;
        font-size: 15px;
        line-height: 1.6;
        box-sizing: border-box;
        transition: all .3s ease;
    }

    .gallery-form-control::placeholder {
        color: #aaa;
        font-size: 14px;
    }

    .gallery-form-control:focus {
        background: #fff;
        border-color: #b3955d;
        box-shadow: 0 0 0 4px rgba(179, 149, 93, .12);
    }

    .gallery-form-control.is-invalid {
        border-color: #dc3545;
    }

    .gallery-form-group textarea {
        min-height: 160px;
        resize: vertical;
    }

    .gallery-current-image {
        width: 100%;
        max-width: 480px;
        height: 280px;
        margin-bottom: 22px;
        overflow: hidden;
        background: #f0eee7;
        border: 1px solid #e9e3d6;
        border-radius: 20px;
        box-shadow: 0 5px 18px rgba(18, 61, 50, .06);
    }

    .gallery-current-image img,
    .gallery-preview-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .gallery-current-image:hover img {
        transform: scale(1.04);
    }

    .gallery-preview-wrapper {
        display: none;
        margin-top: 25px;
    }

    .gallery-preview-wrapper p {
        margin-bottom: 12px;
        color: #123d32;
        font-size: 14px;
        font-weight: 700;
    }

    .gallery-preview-image {
        width: 100%;
        max-width: 480px;
        height: 280px;
        border: 1px solid #e9e3d6;
        border-radius: 20px;
        box-shadow: 0 5px 18px rgba(18, 61, 50, .06);
    }

    .gallery-form-hint {
        margin-top: 11px;
        color: #888;
        font-size: 13px;
        line-height: 1.7;
    }

    .gallery-form-error {
        display: block;
        margin-top: 9px;
        font-size: 13px;
    }

    .gallery-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #eee9dd;
    }

    .gallery-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-width: 145px;
        padding: 13px 27px;
        border: 1px solid;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-sizing: border-box;
        transition: all .3s ease;
    }

    .gallery-btn-cancel {
        color: #123d32;
        background: transparent;
        border-color: #123d32;
    }

    .gallery-btn-cancel:hover {
        color: #fff;
        background: #123d32;
        border-color: #123d32;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(18, 61, 50, .18);
    }

    .gallery-btn-save {
        color: #fff;
        background: #b3955d;
        border-color: #b3955d;
    }

    .gallery-btn-save:hover {
        color: #b3955d;
        background: #fff;
        border-color: #b3955d;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(179, 149, 93, .18);
    }

    .gallery-action-btn:focus-visible {
        outline: 3px solid rgba(179, 149, 93, .4);
        outline-offset: 3px;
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

    @media (max-width: 992px) {
        .gallery-edit-section {
            padding-right: 25px;
            padding-left: 25px;
        }

        .gallery-edit-card {
            padding: 32px;
        }
    }

    @media (max-width: 768px) {
        .gallery-edit-section {
            padding: 30px 15px 55px;
        }

        .gallery-edit-header {
            margin-bottom: 25px;
        }

        .gallery-edit-header h1 {
            font-size: 28px;
        }

        .gallery-edit-header span {
            font-size: 12px;
        }

        .gallery-edit-card {
            padding: 23px;
            border-radius: 20px;
        }

        .gallery-form-group {
            margin-bottom: 24px;
        }

        .gallery-form-group label {
            font-size: 14px;
        }

        .gallery-form-control {
            padding: 13px 15px;
            font-size: 14px;
        }

        .gallery-form-group textarea {
            min-height: 130px;
        }

        .gallery-current-image,
        .gallery-preview-image {
            height: 220px;
        }

        .gallery-form-actions {
            justify-content: stretch;
            gap: 10px;
        }

        .gallery-form-actions .gallery-action-btn {
            flex: 1;
            min-width: 0;
            padding: 12px 15px;
            font-size: 13px;
        }
    }

    @media (max-width: 420px) {
        .gallery-edit-header {
            align-items: flex-start;
        }

        .gallery-edit-header h1 {
            font-size: 25px;
        }

        .gallery-edit-card {
            padding: 18px;
        }

        .gallery-current-image,
        .gallery-preview-image {
            height: 190px;
        }

        .gallery-form-actions {
            flex-direction: column-reverse;
        }

        .gallery-form-actions .gallery-action-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gallery-edit-header,
        .gallery-edit-card {
            animation: none;
        }

        .gallery-edit-card,
        .gallery-form-control,
        .gallery-action-btn,
        .gallery-current-image img {
            transition: none;
        }
    }
</style>

<section class="gallery-edit-section">
    <div class="container">

        <div class="gallery-edit-header">
            <div>
                <span>Admin Panel</span>
                <h1>Edit Foto Galeri</h1>
            </div>
        </div>

        <div class="gallery-edit-card">

            <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="gallery-form-group">
                    <label for="judul">Judul Foto</label>

                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        class="gallery-form-control @error('judul') is-invalid @enderror"
                        value="{{ old('judul', $gallery->judul) }}"
                        placeholder="Masukkan judul foto"
                        required
                    >

                    @error('judul')
                        <small class="text-danger gallery-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="gallery-form-group">
                    <label for="deskripsi">Deskripsi</label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="gallery-form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Masukkan deskripsi foto"
                    >{{ old('deskripsi', $gallery->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <small class="text-danger gallery-form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="gallery-form-group">
                    <label>Foto Saat Ini</label>

                    <div class="gallery-current-image">
                        <img
                            src="{{ asset('storage/' . $gallery->gambar) }}"
                            alt="{{ $gallery->judul }}"
                        >
                    </div>

                    <label for="gambar">Ganti Foto</label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        class="gallery-form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <div class="gallery-form-hint">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.
                    </div>

                    @error('gambar')
                        <small class="text-danger gallery-form-error">{{ $message }}</small>
                    @enderror

                    <div class="gallery-preview-wrapper" id="previewWrapper">
                        <p>Preview Foto Baru</p>
                        <img src="" alt="Preview foto baru" class="gallery-preview-image" id="previewImage">
                    </div>
                </div>

                <div class="gallery-form-actions">
                    <a href="{{ route('admin.gallery.index') }}" class="gallery-action-btn gallery-btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>

                    <button type="submit" class="gallery-action-btn gallery-btn-save">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

<script>
    const galleryInput = document.getElementById('gambar');
    const previewWrapper = document.getElementById('previewWrapper');
    const previewImage = document.getElementById('previewImage');

    galleryInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            previewImage.src = URL.createObjectURL(file);
            previewWrapper.style.display = 'block';
        } else {
            previewImage.src = '';
            previewWrapper.style.display = 'none';
        }
    });
</script>

@endsection