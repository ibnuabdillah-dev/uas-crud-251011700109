<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Penyewa;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function create(Lapangan $lapangan)
    {
        if ($lapangan->kondisi !== 'Baik') {
            return redirect()->route('lapangan.detail', $lapangan)
                ->with('error', 'Lapangan ini sedang tidak tersedia untuk pemesanan.');
        }

        return view('booking.create', compact('lapangan'));
    }

    public function store(Request $request, Lapangan $lapangan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string|max:1000',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'durasi' => 'required|integer|min:1|max:12',
        ]);

        if ($lapangan->kondisi !== 'Baik') {
            throw ValidationException::withMessages([
                'lapangan' => 'Lapangan ini sedang tidak tersedia untuk pemesanan.',
            ]);
        }

        $jamMulai = $validated['jam_mulai'];
        $jamSelesai = date(
            'H:i:s',
            strtotime($jamMulai) + ($validated['durasi'] * 3600)
        );

        if (strtotime($jamSelesai) <= strtotime($jamMulai)) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam selesai melewati batas waktu dalam satu hari.',
            ]);
        }

        if (strtotime($validated['tanggal_sewa']) === strtotime(date('Y-m-d'))) {
            if (strtotime($jamMulai) <= strtotime(now()->format('H:i'))) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jam booking harus lebih besar dari waktu sekarang.',
                ]);
            }
        }

        $pemesanan = DB::transaction(function () use ($validated, $lapangan, $jamMulai, $jamSelesai) {
            $bentrok = Pemesanan::where('lapangan_id', $lapangan->id)
                ->where('tanggal_sewa', $validated['tanggal_sewa'])
                ->whereIn('status', ['Menunggu', 'Dikonfirmasi'])
                ->where('jam_mulai', '<', $jamSelesai)
                ->where('jam_selesai', '>', $jamMulai)
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal tersebut sudah dipesan. Silakan pilih jam lain.',
                ]);
            }

            $penyewa = Penyewa::create([
                'nama' => $validated['nama'],
                'no_telepon' => $validated['no_telepon'],
                'email' => $validated['email'] ?? null,
                'alamat' => $validated['alamat'],
            ]);

            return Pemesanan::create([
                'penyewa_id' => $penyewa->id,
                'lapangan_id' => $lapangan->id,
                'tanggal_sewa' => $validated['tanggal_sewa'],
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'harga_per_jam' => $lapangan->harga_per_jam,
                'total_harga' => $lapangan->harga_per_jam * $validated['durasi'],
                'status' => 'Menunggu',
            ]);
        });

        return redirect()->route('booking.success', $pemesanan)
            ->with('success', 'Booking berhasil dikirim. Silakan tunggu konfirmasi dari admin.');
    }

    public function success(Pemesanan $pemesanan)
    {
        $pemesanan->load(['lapangan', 'penyewa']);

        return view('booking.success', compact('pemesanan'));
    }
}