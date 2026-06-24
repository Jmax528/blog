<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use function Laravel\Prompts\title;

class Post extends Model
{
    use Searchable;

    protected $fillable = [
        'title',
        'intro',
        'body',
        'published_at',
        'media',
        'user_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];



    public function scopeOwnedBy($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->when($search, function ($q) use ($search) {
            $q->where(function ($q2) use ($search) {
                $q2->where('title', 'like', "%{$search}%")
                    ->orWhere('intro', 'like', "%{$search}%");
            });

        });

    }

//    scout searches through the whole db, maybe usefull in the future
//    public function toSearchableArray(): array {
//        return [
//            'title' => $this->title,
//            'intro' => $this->intro,
//            'body' => $this->body,
//        ];
//    }

}


