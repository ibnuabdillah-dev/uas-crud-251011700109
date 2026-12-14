<?php

use Illuminate\Support\Facades\Route;
use App\Models\Gallery;
use App\Models\Profile;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\LaporanController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/lapangan', [HomeController::class, 'lapangan'])->name('lapangan.index');

Route::get('/lapangan/{lapangan}', [HomeController::class, 'detail'])->name('lapangan.detail');

Route::get('/booking/{lapangan}', [BookingController::class, 'create'])->name('booking.create');

Route::post('/booking/{lapangan}', [BookingController::class, 'store'])->name('booking.store');

Route::get('/booking/berhasil/{pemesanan}', [BookingController::class, 'success'])->name('booking.success');

Route::get('/tentang-kami', function () {
    $profile = Profile::first();
    return view('about', compact('profile'));
})->name('tentang');

Route::get('/galeri', function () {
    $galleries = Gallery::latest()->get();

    return view('gallery', compact('galleries'));
})->name('galeri');

Route::get('/kontak', function () {
    return view('contact');
})->name('kontak');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('authenticate');

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');

        Route::resource('lapangan', LapanganController::class);

        Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

        Route::resource('gallery', GalleryController::class)->except(['show']);

        Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
        Route::put('/pemesanan/{pemesanan}', [PemesananController::class, 'update'])->name('pemesanan.update');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    });
});