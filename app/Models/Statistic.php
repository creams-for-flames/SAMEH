<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;

class Statistic extends Model
{
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'counter',
        'icon',
        'status',
        'deleter_id',
    ];
    protected $appends = ['title'];

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }

}
