<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function getDataLaporan($bulan, $tahun)
    {
        $pemesanans = Pemesanan::with(['penyewa', 'lapangan'])
            ->whereYear('tanggal_sewa', $tahun)
            ->whereMonth('tanggal_sewa', $bulan)
            ->orderBy('tanggal_sewa')
            ->orderBy('jam_mulai')
            ->get();

        $totalBooking = $pemesanans->count();

        $totalMenunggu = $pemesanans->where('status', 'Menunggu')->count();
        $totalDikonfirmasi = $pemesanans->where('status', 'Dikonfirmasi')->count();
        $totalSelesai = $pemesanans->where('status', 'Selesai')->count();
        $totalDibatalkan = $pemesanans->where('status', 'Dibatalkan')->count();

        $totalPendapatan = $pemesanans
            ->where('status', 'Selesai')
            ->sum('total_harga');

        return compact(
            'pemesanans',
            'totalBooking',
            'totalMenunggu',
            'totalDikonfirmasi',
            'totalSelesai',
            'totalDibatalkan',
            'totalPendapatan',
            'bulan',
            'tahun'
        );
    }

    public function index(Request $request)
    {
        $request->validate([
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2020|max:2100',
        ]);

        $bulan = (int) $request->input('bulan', date('m'));
        $tahun = (int) $request->input('tahun', date('Y'));

        $data = $this->getDataLaporan($bulan, $tahun);

        return view('admin.laporan.index', $data);
    }

    public function pdf(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
        ]);

        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        $data = $this->getDataLaporan($bulan, $tahun);

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)
            ->translatedFormat('F');

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Booking-' . $namaBulan . '-' . $tahun . '.pdf');
    }
}