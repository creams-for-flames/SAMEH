<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Builder;

class Project extends Model
{
    public $route_name = 'project';
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'status',
        'category_id',
        'ar_description',
        'en_description',
        'url',
        'img',
        'bg',
        'date',
        'client',
        'featured',
        'views',
        'user_id',
        'deleter_id',
    ];

    protected $appends = ['route', 'title', 'description'];
    public $og_type = 'article';


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function details()
    {
        return $this->morphOne(Details::class, 'entity');
    }

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }
}
