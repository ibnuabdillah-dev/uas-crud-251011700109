@extends('admin.layouts.app')
@section('title', 'Tambah Lapangan | Nakula Padel Court')
@section('content')

<style>
    .lapangan-create-section {
        min-height: 85vh;
        padding: 50px 35px 80px;
        background: #f5f2e9;
    }

    .lapangan-create-section .container {
        max-width: 1150px;
        padding-right: 15px;
        padding-left: 15px;
    }

    .lapangan-create-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 35px;
        animation: fadeDown .6s ease;
    }

    .lapangan-create-header span {
        color: #b3955d;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .lapangan-create-header h1 {
        margin: 10px 0 0;
        color: #123d32;
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
    }

    .lapangan-create-header p {
        margin: 10px 0 0;
        color: #858585;
        font-size: 15px;
        line-height: 1.7;
    }

    .lapangan-create-card {
        padding: 42px;
        background: #fff;
        border: 1px solid #e9e3d6;
        border-radius: 26px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .05);
        animation: fadeUp .7s ease;
        transition: box-shadow .35s ease;
    }

    .lapangan-create-card:hover {
        box-shadow: 0 14px 35px rgba(18, 61, 50, .10);
    }

    .lapangan-form-group {
        margin-bottom: 28px;
    }

    .lapangan-form-group label {
        display: block;
        margin-bottom: 12px;
        color: #123d32;
        font-size: 15px;
        font-weight: 700;
    }

    .lapangan-form-control {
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

    .lapangan-form-control::placeholder {
        color: #aaa;
        font-size: 14px;
    }

    .lapangan-form-control:focus {
        background: #fff;
        border-color: #b3955d;
        box-shadow: 0 0 0 4px rgba(179, 149, 93, .12);
    }

    .lapangan-form-control.is-invalid {
        border-color: #dc3545;
    }

    .lapangan-form-group textarea {
        min-height: 145px;
        resize: vertical;
    }

    .lapangan-form-group small {
        display: block;
        margin-top: 10px;
        color: #888;
        font-size: 13px;
        line-height: 1.7;
    }

    .lapangan-form-group .invalid-feedback {
        margin-top: 8px;
        font-size: 13px;
    }

    .lapangan-price-group {
        display: flex;
        align-items: stretch;
    }

    .lapangan-price-prefix {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 65px;
        padding: 0 16px;
        color: #123d32;
        background: #eeeadd;
        border: 1px solid #e5dfd2;
        border-right: 0;
        border-radius: 14px 0 0 14px;
        font-size: 15px;
        font-weight: 700;
    }

    .lapangan-price-group .lapangan-form-control {
        border-radius: 0 14px 14px 0;
    }

    .lapangan-form-control[type="file"] {
        padding: 12px 15px;
        cursor: pointer;
    }

    .lapangan-form-control[type="file"]::file-selector-button {
        margin-right: 14px;
        padding: 9px 15px;
        color: #123d32;
        background: #eeeadd;
        border: 0;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .3s ease;
    }

    .lapangan-form-control[type="file"]::file-selector-button:hover {
        color: #fff;
        background: #123d32;
    }

    .lapangan-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #eee9dd;
    }

    .lapangan-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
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

    .lapangan-btn-cancel {
        color: #123d32;
        background: transparent;
        border-color: #123d32;
    }

    .lapangan-btn-cancel:hover {
        color: #fff;
        background: #123d32;
        border-color: #123d32;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(18, 61, 50, .18);
    }

    .lapangan-btn-save {
        color: #fff;
        background: #b3955d;
        border-color: #b3955d;
    }

    .lapangan-btn-save:hover {
        color: #b3955d;
        background: #fff;
        border-color: #b3955d;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(179, 149, 93, .18);
    }

    .lapangan-action-btn:focus-visible {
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
        .lapangan-create-section {
            padding-right: 25px;
            padding-left: 25px;
        }

        .lapangan-create-card {
            padding: 32px;
        }
    }

    @media (max-width: 768px) {
        .lapangan-create-section {
            padding: 30px 15px 55px;
        }

        .lapangan-create-header h1 {
            font-size: 28px;
        }

        .lapangan-create-header span {
            font-size: 12px;
        }

        .lapangan-create-header p {
            font-size: 14px;
        }

        .lapangan-create-card {
            padding: 23px;
            border-radius: 20px;
        }

        .lapangan-form-group {
            margin-bottom: 23px;
        }

        .lapangan-form-group label {
            font-size: 14px;
        }

        .lapangan-form-control {
            padding: 13px 15px;
            font-size: 14px;
        }

        .lapangan-form-group textarea {
            min-height: 125px;
        }

        .lapangan-form-actions {
            justify-content: stretch;
            gap: 10px;
        }

        .lapangan-form-actions .lapangan-action-btn {
            flex: 1;
            min-width: 0;
            padding: 12px 15px;
            font-size: 13px;
        }
    }

    @media (max-width: 420px) {
        .lapangan-create-header h1 {
            font-size: 25px;
        }

        .lapangan-create-card {
            padding: 18px;
        }

        .lapangan-form-actions {
            flex-direction: column-reverse;
        }

        .lapangan-form-actions .lapangan-action-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .lapangan-create-header,
        .lapangan-create-card {
            animation: none;
        }

        .lapangan-create-card,
        .lapangan-form-control,
        .lapangan-action-btn {
            transition: none;
        }
    }
</style>

<section class="lapangan-create-section">
    <div class="container">

        <div class="lapangan-create-header">
            <div>
                <span>Admin Panel</span>
                <h1>Tambah Lapangan</h1>
                <p>Masukkan informasi lapangan yang ingin ditambahkan ke Nakula Padel Court.</p>
            </div>
        </div>

        <div class="lapangan-create-card">

            <form action="{{ route('admin.lapangan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="lapangan-form-group">
                    <label for="nama_lapangan">Nama Lapangan</label>

                    <input
                        type="text"
                        name="nama_lapangan"
                        id="nama_lapangan"
                        class="lapangan-form-control @error('nama_lapangan') is-invalid @enderror"
                        value="{{ old('nama_lapangan') }}"
                        placeholder="Contoh: Nakula Padel Arena"
                        required
                    >

                    @error('nama_lapangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lapangan-form-group">
                    <label for="deskripsi">Deskripsi Lapangan</label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="lapangan-form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Ceritakan fasilitas, suasana, dan keunggulan lapangan..."
                        required
                    >{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small>Deskripsi ini akan ditampilkan pada halaman detail lapangan.</small>
                </div>

                <div class="lapangan-form-group">
                    <label for="gambar">Gambar Lapangan</label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        class="lapangan-form-control @error('gambar') is-invalid @enderror"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lapangan-form-group">
                    <label for="jenis">Jenis Lapangan</label>

                    <input
                        type="text"
                        name="jenis"
                        id="jenis"
                        class="lapangan-form-control @error('jenis') is-invalid @enderror"
                        value="{{ old('jenis') }}"
                        placeholder="Contoh: Indoor / Outdoor"
                        required
                    >

                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lapangan-form-group">
                    <label for="lokasi">Lokasi</label>

                    <textarea
                        name="lokasi"
                        id="lokasi"
                        class="lapangan-form-control @error('lokasi') is-invalid @enderror"
                        placeholder="Masukkan alamat lengkap lapangan"
                        required
                    >{{ old('lokasi') }}</textarea>

                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lapangan-form-group">
                    <label for="harga_per_jam">Harga Sewa per Jam</label>

                    <div class="lapangan-price-group">
                        <span class="lapangan-price-prefix">Rp</span>

                        <input
                            type="text"
                            name="harga_per_jam"
                            id="harga_per_jam"
                            class="lapangan-form-control price-input @error('harga_per_jam') is-invalid @enderror"
                            value="{{ old('harga_per_jam') ? number_format((int) old('harga_per_jam'), 0, ',', '.') : '' }}"
                            placeholder="Contoh: 150.000"
                            inputmode="numeric"
                            required
                        >
                    </div>

                    @error('harga_per_jam')
                        <div class="text-danger mt-2" style="font-size: 13px;">{{ $message }}</div>
                    @enderror

                    <small>Masukkan harga sewa dalam Rupiah. Contoh: 150.000.</small>
                </div>

                <div class="lapangan-form-group">
                    <label for="kondisi">Kondisi Lapangan</label>

                    <select
                        name="kondisi"
                        id="kondisi"
                        class="lapangan-form-control @error('kondisi') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih kondisi lapangan</option>
                        <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Perlu Perawatan" {{ old('kondisi') == 'Perlu Perawatan' ? 'selected' : '' }}>Perlu Perawatan</option>
                        <option value="Rusak" {{ old('kondisi') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>

                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="lapangan-form-actions">
                    <a href="{{ route('admin.lapangan.index') }}" class="lapangan-action-btn lapangan-btn-cancel">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>

                    <button type="submit" class="lapangan-action-btn lapangan-btn-save">
                        <i class="fas fa-save"></i>
                        Simpan Lapangan
                    </button>
                </div>

            </form>

        </div>
    </div>
</section>

<script>
    const hargaInput = document.getElementById('harga_per_jam');

    hargaInput.addEventListener('input', function () {
        let angka = this.value.replace(/\D/g, '');

        this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    });

    document.querySelector('.lapangan-create-card form').addEventListener('submit', function () {
        hargaInput.value = hargaInput.value.replace(/\D/g, '');
    });
</script>

@endsection