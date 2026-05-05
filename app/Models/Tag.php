<?php

namespace App\Models;

class Tag extends Model
{
    public $route_name = 'post_tag';
    protected $fillable = [
        'sort',
        'status',
        'ar_title',
        'en_title',
        'reputation',
        'slug',
        'user_id',
    ];

    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }

}
