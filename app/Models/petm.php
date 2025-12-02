<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class petm extends Model
{
    protected $table = 'pets';

    protected $fillable = [
        'nama_hewan',
        'pet_type_id',
        'gender',
        'deskripsi',
        'status',
        'gambar_hewan',
        'umur',
    ];
}
