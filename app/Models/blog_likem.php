<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog_likem extends Model
{
    protected $table = 'blogs_like';

    protected $fillable = [
        'user_id',
        'blog_post_id',

    ];
}
