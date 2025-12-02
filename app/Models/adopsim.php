<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class adopsim extends Model
{
    protected $table = 'adopsis';

    protected $fillable = [
        'user_id',
        'pet_id',
        'username_full_name',
        'no_hp_user',
        'email',
        'status_adopsi',
        'admin_note',
    ];
}
