<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class eventm extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'judul_acara',
        'deskripsi_acara',
        'lokasi',
        'tanggal',
        'banner_gambar',
    ];
}
