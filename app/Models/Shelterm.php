<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shelterm extends Model
{
    protected $table = 'shelters';

    protected $fillable = [
        'nama',
        'deskripsi',
        'alamat_pet_shelter',
        'email',
        'no_hp',
        'lokasi',
    ];
}
