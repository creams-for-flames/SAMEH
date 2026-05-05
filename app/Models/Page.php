<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Builder;

class Page extends Model
{
    public $route_name = 'page';
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'ar_slogan',
        'en_slogan',
        'status',
        'category_id',
        'ar_description',
        'en_description',
        'img',
        'bg',
        'icon',
        'views',
        'user_id',
        'parent_id',
        'deleter_id',
        'url',
        'show_side_menu',
        'show_in_side_menu',
        'projects_category_id',
    ];

    protected $appends = ['route', 'title', 'description', 'slogan'];
    public $og_type = 'article';


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function projects_category()
    {
        return $this->belongsTo(Category::class, 'projects_category_id');
    }

    public function details()
    {
        return $this->morphOne(Details::class, 'entity');
    }

    public function sub_pages()
    {
        return $this->hasMany(Page::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    function getSloganAttribute()
    {
        if (in_array('slogan', $this->appends))
            return @$this->attributes[app()->getLocale() . '_slogan'];
    }

    public function getRouteAttribute()
    {
        if ($this->url)
            return url(trim($this->url, '/'));
        return route('page', [$this->id, $this->slug]);
    }

    public function scopeRoot($q)
    {
        $q->whereNull('parent_id');
    }

    protected static function booted()
    {
        if (!app('is_admin')) {
            static::addGlobalScope(new ActiveScope());
            static::addGlobalScope(new SortedScope());
        }
    }
}
