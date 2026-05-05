<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;

class Slider extends Model
{
    protected $fillable = [
        'sort',
        'ar_slogan',
        'en_slogan',
        'ar_title',
        'en_title',
        'ar_url',
        'en_url',
        'img',
        'status',
    ];
    protected $appends = ['title', 'url'];

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }

    public function getUrlAttribute()
    {
        return $this->ar_url;
        $l = app()->getLocale();
        return $this->{"{$l}_url"};
    }
}
