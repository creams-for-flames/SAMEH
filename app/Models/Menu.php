<?php

namespace App\Models;
class Menu extends Model
{
    protected $fillable = [
        'sort',
        'status',
        'title',
        'user_id',
        'deleter_id',
    ];

    public function links()
    {
        return $this->hasMany(Link::class);
    }

}

