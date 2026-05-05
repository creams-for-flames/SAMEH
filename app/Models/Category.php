<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Builder;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'ar_slogan',
        'en_slogan',
        'ar_description',
        'en_description',
        'status',
        'type',
        'slug',
        'user_id',
        'deleter_id',
    ];

    protected static $list = [];
    protected $appends = ['title', 'description', 'slogan'];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }

    function getSloganAttribute()
    {
        return $this->attributes[app()->getLocale() . '_slogan'];
    }
}
