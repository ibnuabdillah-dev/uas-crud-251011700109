<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanans = Pemesanan::with(['penyewa', 'lapangan'])
            ->latest()
            ->paginate(10);

        $totalBooking = Pemesanan::count();

        $totalMenunggu = Pemesanan::where('status', 'Menunggu')->count();

        $totalDikonfirmasi = Pemesanan::where('status', 'Dikonfirmasi')->count();

        $totalSelesai = Pemesanan::where('status', 'Selesai')->count();

        $totalPendapatan = Pemesanan::where('status', 'Selesai')
            ->sum('total_harga');

        return view('admin.pemesanan.index', compact(
            'pemesanans',
            'totalBooking',
            'totalMenunggu',
            'totalDikonfirmasi',
            'totalSelesai',
            'totalPendapatan'
        ));
    }

    public function show(Pemesanan $pemesanan)
    {
        $pemesanan->load(['penyewa', 'lapangan']);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function update(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Menunggu',
                    'Dikonfirmasi',
                    'Selesai',
                    'Dibatalkan',
                ]),
            ],
        ]);

        $pemesanan->status = $validated['status'];
        $pemesanan->save();

        return redirect()
            ->route('admin.pemesanan.index')
            ->with('success', 'Status pemesanan berhasil diperbarui.');
    }
}