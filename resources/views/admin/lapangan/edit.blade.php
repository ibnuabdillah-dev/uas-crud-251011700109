@extends('admin.layouts.app')
@section('title', 'Edit Lapangan | Nakula Padel Court')
@section('content')

<style>
    .edit-lapangan-section {
        min-height: 85vh;
        padding: 60px 0 90px;
        background: #f5f2e9;
    }

    .edit-lapangan-section .container {
        max-width: 1180px;
    }

    .edit-lapangan-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-bottom: 40px;
        animation: fadeDown .6s ease;
    }

    .edit-lapangan-heading span {
        color: #b3955d;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .edit-lapangan-heading h1 {
        margin: 12px 0 0;
        color: #123d32;
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
    }

    .edit-lapangan-heading p {
        margin: 12px 0 0;
        color: #777;
        font-size: 15px;
        line-height: 1.7;
    }

    .edit-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 25px;
        color: #123d32;
        background: #fff;
        border: 1px solid #d8d3c7;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .3s ease;
    }

    .edit-back-btn:hover {
        color: #fff;
        background: #123d32;
        border-color: #123d32;
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(18, 61, 50, .15);
    }

    .edit-lapangan-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9e3d6;
        border-radius: 30px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, .05);
        animation: fadeUp .7s ease;
        transition: box-shadow .35s ease;
    }

    .edit-lapangan-card:hover {
        box-shadow: 0 16px 40px rgba(18, 61, 50, .09);
    }

    .edit-card-heading {
        padding: 32px 45px;
        background: linear-gradient(120deg, #123d32, #1c5140);
    }

    .edit-card-heading h4 {
        margin: 0;
        color: #fff;
        font-size: 21px;
        font-weight: 800;
    }

    .edit-card-heading p {
        margin: 9px 0 0;
        color: rgba(255, 255, 255, .75);
        font-size: 14px;
        line-height: 1.7;
    }

    .edit-lapangan-body {
        padding: 45px;
    }

    .edit-form-group {
        margin-bottom: 30px;
    }

    .edit-form-label {
        display: block;
        margin-bottom: 13px;
        color: #244638;
        font-size: 15px;
        font-weight: 700;
    }

    .edit-form-control {
        width: 100%;
        min-height: 54px;
        padding: 14px 19px;
        color: #333;
        background: #fff;
        border: 1px solid #e3e0d7;
        border-radius: 15px;
        font-family: inherit;
        font-size: 15px;
        transition: all .3s ease;
    }

    .edit-form-control:focus {
        color: #333;
        background: #fff;
        border-color: #b3955d;
        box-shadow: 0 0 0 4px rgba(179, 149, 93, .13);
        outline: none;
    }

    .edit-form-control::placeholder {
        color: #aaa;
        font-size: 14px;
    }

    textarea.edit-form-control {
        min-height: 130px;
        resize: vertical;
        line-height: 1.8;
    }

    #lokasi {
        min-height: 100px;
    }

    select.edit-form-control {
        cursor: pointer;
    }

    .edit-form-hint {
        display: block;
        margin-top: 11px;
        color: #929292;
        font-size: 13px;
        line-height: 1.7;
    }

    .edit-form-control.is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        margin-top: 9px;
        font-size: 13px;
    }

    .edit-current-image {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 22px;
        margin-bottom: 20px;
        padding: 20px;
        background: #faf9f5;
        border: 1px solid #eee9dd;
        border-radius: 20px;
    }

    .edit-current-image img {
        width: 190px;
        height: 130px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
        transition: transform .3s ease;
    }

    .edit-current-image img:hover {
        transform: scale(1.04);
    }

    .edit-current-image-info strong {
        display: block;
        margin-bottom: 8px;
        color: #123d32;
        font-size: 15px;
    }

    .edit-current-image-info span {
        color: #888;
        font-size: 13px;
        line-height: 1.7;
    }

    .edit-file-input {
        padding: 12px 15px;
        cursor: pointer;
    }

    .edit-file-input::file-selector-button {
        margin: -5px 13px -5px -5px;
        padding: 9px 15px;
        color: #123d32;
        background: #edf1eb;
        border: 0;
        border-radius: 9px;
        font-weight: 700;
        cursor: pointer;
    }

    .edit-input-group {
        display: flex;
        align-items: stretch;
    }

    .edit-input-group .edit-input-prefix {
        display: flex;
        align-items: center;
        padding: 0 22px;
        color: #123d32;
        background: #f5f4ee;
        border: 1px solid #e3e0d7;
        border-right: 0;
        border-radius: 15px 0 0 15px;
        font-size: 15px;
        font-weight: 800;
    }

    .edit-input-group .edit-form-control {
        border-radius: 0 15px 15px 0;
    }

    .edit-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 42px;
        padding-top: 30px;
        border-top: 1px solid #eeeae1;
    }

    .edit-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-width: 155px;
        padding: 15px 27px;
        border: 1px solid transparent;
        border-radius: 40px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .3s ease;
    }

    .edit-btn-cancel {
        color: #555;
        background: #f5f4ef;
        border-color: #e5e1d7;
    }

    .edit-btn-cancel:hover {
        color: #123d32;
        background: #eae8df;
        transform: translateY(-3px);
    }

    .edit-btn-save {
        color: #fff;
        background: linear-gradient(120deg, #b3955d, #c6a66b);
        border-color: #b3955d;
        box-shadow: 0 5px 15px rgba(179, 149, 93, .18);
    }

    .edit-btn-save:hover {
        color: #fff;
        background: #987b48;
        border-color: #987b48;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(179, 149, 93, .28);
    }

    .edit-error-alert {
        margin-bottom: 30px;
        padding: 22px 25px;
        border: 1px solid #f1c5c5;
        border-radius: 18px;
        animation: fadeUp .5s ease;
    }

    .edit-error-alert ul {
        padding-left: 22px;
        line-height: 1.9;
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
        .edit-lapangan-section {
            padding: 35px 0 60px;
        }

        .edit-lapangan-header {
            margin-bottom: 28px;
        }

        .edit-lapangan-heading h1 {
            font-size: 29px;
        }

        .edit-card-heading {
            padding: 27px;
        }

        .edit-lapangan-body {
            padding: 28px;
        }

        .edit-form-group {
            margin-bottom: 25px;
        }

        .edit-current-image {
            align-items: flex-start;
            flex-direction: column;
        }

        .edit-current-image img {
            width: 100%;
            max-width: 300px;
            height: 190px;
        }

        .edit-form-actions {
            margin-top: 30px;
        }
    }

    @media (max-width: 480px) {
        .edit-lapangan-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .edit-lapangan-heading h1 {
            font-size: 26px;
        }

        .edit-back-btn {
            width: 100%;
        }

        .edit-lapangan-body {
            padding: 23px 18px;
        }

        .edit-card-heading {
            padding: 24px 20px;
        }

        .edit-form-control {
            min-height: 51px;
            padding: 13px 15px;
        }

        .edit-form-actions {
            flex-direction: column-reverse;
        }

        .edit-action-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .edit-lapangan-header,
        .edit-lapangan-card,
        .edit-error-alert {
            animation: none;
        }

        .edit-lapangan-card,
        .edit-back-btn,
        .edit-form-control,
        .edit-current-image img,
        .edit-action-btn {
            transition: none;
        }
    }
</style>

<section class="edit-lapangan-section">
    <div class="container">

        <div class="edit-lapangan-header">
            <div class="edit-lapangan-heading">
                <span>Admin Panel</span>
                <h1>Edit Lapangan</h1>
                <p>Perbarui informasi lapangan yang sudah terdaftar.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger edit-error-alert">
                <strong>Data belum berhasil disimpan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="edit-lapangan-card">

            <div class="edit-card-heading">
                <h4>Informasi Lapangan</h4>
                <p>Pastikan seluruh informasi yang diperbarui sudah benar sebelum menyimpan perubahan.</p>
            </div>

            <div class="edit-lapangan-body">

                <form action="{{ route('admin.lapangan.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="edit-form-group">
                        <label for="nama_lapangan" class="edit-form-label">
                            Nama Lapangan
                        </label>

                        <input
                            type="text"
                            name="nama_lapangan"
                            id="nama_lapangan"
                            class="edit-form-control @error('nama_lapangan') is-invalid @enderror"
                            value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                            placeholder="Contoh: Nakula Padel Arena"
                            required
                        >

                        @error('nama_lapangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-form-group">
                        <label for="deskripsi" class="edit-form-label">
                            Deskripsi Lapangan
                        </label>

                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            class="edit-form-control @error('deskripsi') is-invalid @enderror"
                            placeholder="Ceritakan fasilitas, suasana, dan keunggulan lapangan..."
                            required
                        >{{ old('deskripsi', $lapangan->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="edit-form-hint">
                            Deskripsi ini akan ditampilkan pada halaman detail lapangan.
                        </small>
                    </div>

                    <div class="edit-form-group">
                        <label for="gambar" class="edit-form-label">
                            Gambar Lapangan
                        </label>

                        @if ($lapangan->gambar)
                            <div class="edit-current-image">
                                <img
                                    src="{{ asset('storage/' . $lapangan->gambar) }}"
                                    alt="{{ $lapangan->nama_lapangan }}"
                                >

                                <div class="edit-current-image-info">
                                    <strong>Gambar Saat Ini</strong>
                                    <span>
                                        Gambar ini akan tetap digunakan jika lu tidak mengunggah gambar baru.
                                    </span>
                                </div>
                            </div>
                        @endif

                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            class="edit-form-control edit-file-input @error('gambar') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="edit-form-hint">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti gambar.
                        </small>
                    </div>

                    <div class="edit-form-group">
                        <label for="jenis" class="edit-form-label">
                            Jenis Lapangan
                        </label>

                        <input
                            type="text"
                            name="jenis"
                            id="jenis"
                            class="edit-form-control @error('jenis') is-invalid @enderror"
                            value="{{ old('jenis', $lapangan->jenis) }}"
                            placeholder="Contoh: Indoor / Outdoor"
                            required
                        >

                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-form-group">
                        <label for="lokasi" class="edit-form-label">
                            Lokasi
                        </label>

                        <textarea
                            name="lokasi"
                            id="lokasi"
                            rows="3"
                            class="edit-form-control @error('lokasi') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap lapangan"
                            required
                        >{{ old('lokasi', $lapangan->lokasi) }}</textarea>

                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-form-group">
                        <label for="harga_per_jam" class="edit-form-label">
                            Harga Sewa per Jam
                        </label>

                        <div class="edit-input-group">
                            <span class="edit-input-prefix">Rp</span>

                            <input
                                type="number"
                                name="harga_per_jam"
                                id="harga_per_jam"
                                class="edit-form-control @error('harga_per_jam') is-invalid @enderror"
                                value="{{ old('harga_per_jam', $lapangan->harga_per_jam) }}"
                                placeholder="Contoh: 150000"
                                min="1"
                                step="1"
                                required
                            >
                        </div>

                        @error('harga_per_jam')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <small class="edit-form-hint">
                            Masukkan nominal Rupiah tanpa titik atau koma. Contoh: 150000.
                        </small>
                    </div>

                    <div class="edit-form-group">
                        <label for="kondisi" class="edit-form-label">
                            Kondisi Lapangan
                        </label>

                        <select
                            name="kondisi"
                            id="kondisi"
                            class="edit-form-control @error('kondisi') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih kondisi lapangan</option>
                            <option value="Baik" {{ old('kondisi', $lapangan->kondisi) == 'Baik' ? 'selected' : '' }}>
                                Baik
                            </option>
                            <option value="Perlu Perawatan" {{ old('kondisi', $lapangan->kondisi) == 'Perlu Perawatan' ? 'selected' : '' }}>
                                Perlu Perawatan
                            </option>
                            <option value="Rusak" {{ old('kondisi', $lapangan->kondisi) == 'Rusak' ? 'selected' : '' }}>
                                Rusak
                            </option>
                        </select>

                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-form-actions">
                        <a href="{{ route('admin.lapangan.index') }}" class="edit-action-btn edit-btn-cancel">
                            <i class="fas fa-times"></i>
                            Batal
                        </a>

                        <button type="submit" class="edit-action-btn edit-btn-save">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>

@endsection