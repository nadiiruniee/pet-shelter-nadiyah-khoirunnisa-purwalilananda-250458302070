<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pet_typem extends Model
{
    protected $table = 'pet_type';

    protected $fillable = [
        'nama',
        'slug',
    ];
}
