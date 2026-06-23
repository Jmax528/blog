<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    protected $fillable = [
        'title',
        'intro',
        'published_at',
        'body',
        'media',
        'user_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

}


