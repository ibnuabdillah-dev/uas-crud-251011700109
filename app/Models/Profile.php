<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'foto',
        'deskripsi',
        'visi',
        'misi',
        'alamat',
        'email',
        'telepon',
        'maps_url',
    ];
}