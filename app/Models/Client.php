<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;

class Client extends Model
{
    protected $fillable = [
        'sort',
        'url',
        'img',
        'status',
    ];

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }

}
