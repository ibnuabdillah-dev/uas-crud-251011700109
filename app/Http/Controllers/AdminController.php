<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Penyewa;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.'
            ])
            ->onlyInput('email');
    }

    public function dashboard()
    {
        $totalLapangan = Lapangan::count();
        $lapanganBaik = Lapangan::where('kondisi', 'Baik')->count();
        $perluPerawatan = Lapangan::where('kondisi', 'Perlu Perawatan')->count();
        $lapanganRusak = Lapangan::where('kondisi', 'Rusak')->count();

        $totalPenyewa = Penyewa::count();
        $totalPemesanan = Pemesanan::count();

        $pemesananBulanIni = Pemesanan::whereMonth('tanggal_sewa', now()->month)
            ->whereYear('tanggal_sewa', now()->year)
            ->count();

        $totalPendapatan = Pemesanan::where('status', 'Selesai')
            ->sum('total_harga');

        $penyewaBulanan = Penyewa::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $pemesananBulanan = Pemesanan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
        ];

        $grafikPenyewa = [];
        $grafikPemesanan = [];

        foreach (range(1, 12) as $bulan) {
            $grafikPenyewa[] = (int) ($penyewaBulanan[$bulan] ?? 0);
            $grafikPemesanan[] = (int) ($pemesananBulanan[$bulan] ?? 0);
        }

        return view('admin.dashboard', compact(
            'totalLapangan',
            'lapanganBaik',
            'perluPerawatan',
            'lapanganRusak',
            'totalPenyewa',
            'totalPemesanan',
            'pemesananBulanIni',
            'totalPendapatan',
            'namaBulan',
            'grafikPenyewa',
            'grafikPemesanan'
        ));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}