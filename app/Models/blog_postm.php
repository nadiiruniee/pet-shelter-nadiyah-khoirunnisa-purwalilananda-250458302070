<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog_postm extends Model
{
    protected $table = 'blogs_post';

    protected $fillable = [
        'judul_post',
        'gambar',
        'kontennya',
    ];
}
