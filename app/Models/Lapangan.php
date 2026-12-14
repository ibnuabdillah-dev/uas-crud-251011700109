<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lapangan extends Model
{
    protected $fillable = [
        'nama_lapangan',
        'deskripsi',
        'gambar',
        'jenis',
        'lokasi',
        'harga_per_jam',
        'kondisi',
    ];

    protected static function booted(): void
    {
        static::creating(function ($lapangan) {
            if (empty($lapangan->kode_lapangan)) {
                do {
                    $kode = 'LP-' . Str::upper(Str::random(5));
                } while (
                    static::where('kode_lapangan', $kode)->exists()
                );

                $lapangan->kode_lapangan = $kode;
            }
        });
    }
}