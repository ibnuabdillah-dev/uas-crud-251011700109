<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemesanan extends Model
{
    protected $fillable = [
        'penyewa_id',
        'lapangan_id',
        'tanggal_sewa',
        'jam_mulai',
        'jam_selesai',
        'harga_per_jam',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_sewa' => 'date',
            'harga_per_jam' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class);
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class);
    }
}