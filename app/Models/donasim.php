<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class donasim extends Model
{
    protected $table = 'donasi';

    protected $fillable = [
        'user_id',
        'donasi_type',
        'image_proof',
        'anonimus',
    ];
}
