@extends('layouts.app')
@section('title', 'Booking Lapangan | Nakula Padel Court')

@push('styles')
<style>
    .booking-section {
        background: var(--cream);
        padding: 55px 0 100px;
        min-height: 700px;
    }

    .booking-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--forest);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 30px;
        transition: .3s;
    }

    .booking-back:hover {
        color: var(--gold);
        transform: translateX(-4px);
    }

    .booking-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .booking-eyebrow {
        color: #ad8b4e;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .booking-title {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 600;
        margin-bottom: 12px;
    }

    .booking-subtitle {
        color: #737c75;
        font-size: 15px;
        margin: 0;
    }

    .booking-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(280px, .8fr);
        gap: 25px;
        align-items: start;
    }

    .booking-card,
    .booking-summary {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 15px 45px rgba(16,43,36,.06);
    }

    .booking-card {
        padding: 35px;
    }

    .booking-card-title {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .booking-card-description {
        color: #858d87;
        font-size: 13px;
        margin-bottom: 28px;
    }

    .booking-label {
        color: var(--forest);
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .booking-label span {
        color: #c34c43;
    }

    .booking-input {
        width: 100%;
        min-height: 49px;
        padding: 12px 15px;
        border: 1px solid #e7e8e1;
        border-radius: 9px;
        background: #fafaf8;
        color: #34463d;
        font-size: 14px;
        outline: none;
        transition: .3s;
    }

    .booking-input:focus {
        border-color: var(--gold);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(173,139,78,.10);
    }

    .booking-input.is-invalid {
        border-color: #dc3545;
    }

    .booking-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
    }

    .booking-field {
        margin-bottom: 21px;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .booking-summary {
        padding: 27px;
        position: sticky;
        top: 25px;
    }

    .summary-heading {
        color: var(--forest);
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .summary-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 11px;
        margin-bottom: 20px;
    }

    .summary-no-image {
        height: 180px;
        background: #f1f0e9;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #858d87;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .summary-name {
        color: var(--forest);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .summary-location {
        color: #858d87;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .summary-divider {
        border: 0;
        border-top: 1px solid #eeeae1;
        margin: 18px 0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .summary-label {
        color: #858d87;
    }

    .summary-value {
        color: var(--forest);
        font-weight: 700;
        text-align: right;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
    }

    .summary-total-label {
        color: var(--forest);
        font-size: 14px;
        font-weight: 700;
    }

    .summary-total-price {
        color: #ad8b4e;
        font-size: 22px;
        font-weight: 800;
    }

    .booking-submit {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 1px solid var(--forest);
        border-radius: 50px;
        padding: 15px 25px;
        margin-top: 25px;
        background: var(--forest);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        cursor: pointer;
        box-shadow: 0 7px 18px rgba(16,43,36,.14);
        transition: all .35s ease;
    }

    .booking-submit i {
        font-size: 16px;
        transition: transform .35s ease;
    }

    .booking-submit:hover {
        background: var(--gold);
        border-color: var(--gold);
        color: var(--forest);
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(173,139,78,.25);
    }

    .booking-submit:hover i {
        transform: translateX(5px);
    }

    .booking-submit:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16,43,36,.12);
    }

    .booking-note {
        color: #858d87;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 16px;
        margin-bottom: 0;
        text-align: center;
    }

    @media (max-width: 991px) {
        .booking-layout {
            grid-template-columns: 1fr;
        }

        .booking-summary {
            position: static;
        }
    }

    @media (max-width: 575px) {
        .booking-section {
            padding: 35px 0 65px;
        }

        .booking-card {
            padding: 23px;
        }

        .booking-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .booking-submit,
        .booking-submit i {
            transition: none;
        }
    }
</style>
@endpush

@section('content')
<section class="booking-section">
    <div class="container">
        <div class="booking-heading">
            <div class="booking-eyebrow">Nakula Padel Court</div>
            <h1 class="booking-title">Booking Lapangan</h1>
            <p class="booking-subtitle">
                Lengkapi data berikut untuk melakukan pemesanan lapangan.
            </p>
        </div>

        @if ($errors->has('lapangan'))
            <div class="alert alert-danger">
                {{ $errors->first('lapangan') }}
            </div>
        @endif

        <form action="{{ route('booking.store', $lapangan) }}" method="POST" id="bookingForm">
            @csrf

            <div class="booking-layout">
                <div class="booking-card">
                    <h2 class="booking-card-title">Informasi Penyewa</h2>
                    <p class="booking-card-description">
                        Masukkan identitas penyewa dengan benar.
                    </p>

                    <div class="booking-field">
                        <label class="booking-label">Nama Lengkap <span>*</span></label>
                        <input
                            type="text"
                            name="nama"
                            class="booking-input @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                        @error('nama')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-grid">
                        <div class="booking-field">
                            <label class="booking-label">Nomor WhatsApp <span>*</span></label>
                            <input
                                type="tel"
                                name="no_telepon"
                                class="booking-input @error('no_telepon') is-invalid @enderror"
                                value="{{ old('no_telepon') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                            @error('no_telepon')
                                <div class="booking-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label class="booking-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="booking-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                            >
                            @error('email')
                                <div class="booking-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="booking-field">
                        <label class="booking-label">Alamat Lengkap <span>*</span></label>
                        <textarea
                            name="alamat"
                            class="booking-input @error('alamat') is-invalid @enderror"
                            rows="3"
                            placeholder="Masukkan alamat lengkap"
                            required
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="summary-divider">

                    <h2 class="booking-card-title">Jadwal Pemesanan</h2>
                    <p class="booking-card-description">
                        Tentukan tanggal, jam mulai, dan durasi bermain.
                    </p>

                    <div class="booking-field">
                        <label class="booking-label">Tanggal Sewa <span>*</span></label>
                        <input
                            type="text"
                            id="tanggal_tampil"
                            class="booking-input @error('tanggal_sewa') is-invalid @enderror"
                            value="{{ old('tanggal_sewa') ? \Carbon\Carbon::parse(old('tanggal_sewa'))->format('d/m/Y') : '' }}"
                            placeholder="DD/MM/YYYY"
                            inputmode="numeric"
                            maxlength="10"
                            autocomplete="off"
                            required
                        >
                        <input
                            type="hidden"
                            name="tanggal_sewa"
                            id="tanggal_sewa"
                            value="{{ old('tanggal_sewa') }}"
                        >
                        @error('tanggal_sewa')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-grid">
                        <div class="booking-field">
                            <label class="booking-label">Jam Mulai <span>*</span></label>
                            <input
                                type="text"
                                name="jam_mulai"
                                id="jam_mulai"
                                class="booking-input @error('jam_mulai') is-invalid @enderror"
                                value="{{ old('jam_mulai') }}"
                                placeholder="HH:MM"
                                inputmode="numeric"
                                maxlength="5"
                                autocomplete="off"
                                required
                            >
                            @error('jam_mulai')
                                <div class="booking-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="booking-field">
                            <label class="booking-label">Durasi Bermain <span>*</span></label>
                            <select
                                name="durasi"
                                id="durasi"
                                class="booking-input @error('durasi') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih durasi</option>
                                @foreach (range(1, 12) as $jam)
                                    <option value="{{ $jam }}" {{ old('durasi') == $jam ? 'selected' : '' }}>
                                        {{ $jam }} Jam
                                    </option>
                                @endforeach
                            </select>
                            @error('durasi')
                                <div class="booking-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="booking-submit">
                        KIRIM PEMESANAN
                    </button>

                    <p class="booking-note">
                        Pemesanan akan berstatus Menunggu sampai admin melakukan konfirmasi.
                    </p>
                </div>

                <aside class="booking-summary">
                    <h3 class="summary-heading">Ringkasan Booking</h3>

                    @if ($lapangan->gambar)
                        <img
                            src="{{ asset('storage/' . $lapangan->gambar) }}"
                            alt="{{ $lapangan->nama_lapangan }}"
                            class="summary-image"
                        >
                    @else
                        <div class="summary-no-image">
                            Gambar Lapangan Belum Tersedia
                        </div>
                    @endif

                    <h4 class="summary-name">{{ $lapangan->nama_lapangan }}</h4>
                    <p class="summary-location">
                        <i class="bi bi-geo-alt"></i>
                        {{ $lapangan->lokasi }}
                    </p>

                    <hr class="summary-divider">

                    <div class="summary-row">
                        <span class="summary-label">Harga per Jam</span>
                        <span class="summary-value">
                            Rp{{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Durasi</span>
                        <span class="summary-value" id="summary-durasi">Belum dipilih</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Jam Selesai</span>
                        <span class="summary-value" id="summary-selesai">-</span>
                    </div>

                    <hr class="summary-divider">

                    <div class="summary-total">
                        <span class="summary-total-label">Total Harga</span>
                        <span
                            class="summary-total-price"
                            id="summary-total"
                            data-harga="{{ $lapangan->harga_per_jam }}"
                        >
                            Rp0
                        </span>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('bookingForm');
        const tanggalTampil = document.getElementById('tanggal_tampil');
        const tanggalSewa = document.getElementById('tanggal_sewa');
        const durasiInput = document.getElementById('durasi');
        const jamMulaiInput = document.getElementById('jam_mulai');
        const summaryDurasi = document.getElementById('summary-durasi');
        const summarySelesai = document.getElementById('summary-selesai');
        const summaryTotal = document.getElementById('summary-total');

        const hargaPerJam = Number(summaryTotal.dataset.harga);

        function formatTanggal(value) {
            const match = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);

            if (!match) {
                return null;
            }

            const hari = Number(match[1]);
            const bulan = Number(match[2]);
            const tahun = Number(match[3]);

            const tanggal = new Date(tahun, bulan - 1, hari);

            if (
                tanggal.getFullYear() !== tahun ||
                tanggal.getMonth() !== bulan - 1 ||
                tanggal.getDate() !== hari
            ) {
                return null;
            }

            return {
                tampilan: value,
                database: `${tahun}-${String(bulan).padStart(2, '0')}-${String(hari).padStart(2, '0')}`
            };
        }

        function formatJam(value) {
            const match = value.match(/^([01]\d|2[0-3]):([0-5]\d)$/);

            return match ? value : null;
        }

        tanggalTampil.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '').slice(0, 8);

            if (value.length > 4) {
                value = value.slice(0, 2) + '/' + value.slice(2, 4) + '/' + value.slice(4);
            } else if (value.length > 2) {
                value = value.slice(0, 2) + '/' + value.slice(2);
            }

            this.value = value;

            const tanggal = formatTanggal(value);
            tanggalSewa.value = tanggal ? tanggal.database : '';
            this.setCustomValidity('');
        });

        jamMulaiInput.addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '').slice(0, 4);

            if (value.length > 2) {
                value = value.slice(0, 2) + ':' + value.slice(2);
            }

            this.value = value;
            this.setCustomValidity('');
            updateBookingSummary();
        });

        function updateBookingSummary() {
            const durasi = Number(durasiInput.value);
            const jamMulai = formatJam(jamMulaiInput.value);

            summaryDurasi.textContent = durasi ? durasi + ' Jam' : 'Belum dipilih';

            if (durasi && jamMulai) {
                const [jam, menit] = jamMulai.split(':').map(Number);
                const totalMenit = (jam * 60) + menit + (durasi * 60);

                if (totalMenit >= 1440) {
                    summarySelesai.textContent = 'Melewati pergantian hari';
                } else {
                    const jamSelesai = String(Math.floor(totalMenit / 60)).padStart(2, '0');
                    const menitSelesai = String(totalMenit % 60).padStart(2, '0');

                    summarySelesai.textContent = jamSelesai + ':' + menitSelesai;
                }
            } else {
                summarySelesai.textContent = '-';
            }

            const total = durasi * hargaPerJam;
            summaryTotal.textContent = 'Rp' + total.toLocaleString('id-ID');
        }

        durasiInput.addEventListener('change', updateBookingSummary);
        jamMulaiInput.addEventListener('change', updateBookingSummary);

        form.addEventListener('submit', function (event) {
            const tanggal = formatTanggal(tanggalTampil.value);
            const jam = formatJam(jamMulaiInput.value);

            if (!tanggal) {
                event.preventDefault();
                tanggalTampil.setCustomValidity('Gunakan format tanggal DD/MM/YYYY yang benar.');
                tanggalTampil.reportValidity();
                tanggalTampil.focus();
                return;
            }

            tanggalTampil.setCustomValidity('');

            const tanggalDipilih = new Date(tanggal.database + 'T00:00:00');
            const hariIni = new Date();
            hariIni.setHours(0, 0, 0, 0);

            if (tanggalDipilih < hariIni) {
                event.preventDefault();
                tanggalTampil.setCustomValidity('Tanggal sewa tidak boleh sebelum hari ini.');
                tanggalTampil.reportValidity();
                tanggalTampil.focus();
                return;
            }

            if (!jam) {
                event.preventDefault();
                jamMulaiInput.setCustomValidity('Gunakan format jam 24 jam HH:MM, contoh 09:00 atau 15:30.');
                jamMulaiInput.reportValidity();
                jamMulaiInput.focus();
                return;
            }

            jamMulaiInput.setCustomValidity('');
            tanggalSewa.value = tanggal.database;
        });

        tanggalTampil.addEventListener('input', function () {
            this.setCustomValidity('');
        });

        updateBookingSummary();
    });
</script>
@endpush