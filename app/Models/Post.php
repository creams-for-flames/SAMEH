<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Builder;

class Post extends Model
{
    public $route_name = 'post';
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'status',
        'img',
        'img_caption',
        'ar_description',
        'en_description',
        'category_id',
        'featured',
        'views',
        'user_id',
        'deleter_id',
        'edits',
        'published_at',
    ];

    protected $appends = ['route', 'short_url', 'title', 'description', 'slug'];
    protected $dates = ['published_at'];
    public $og_type = 'article';


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function details()
    {
        return $this->morphOne(Details::class, 'entity');
    }

    public function scopeFeatured($query)
    {
        return $query->active()->where('featured', 1)->limit(settings('post.featured.count', 1))->orderBy('sort', 'desc');
    }

    public function getShortUrlAttribute()
    {
        return route('post.short_url', $this->id);
    }

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }
}
