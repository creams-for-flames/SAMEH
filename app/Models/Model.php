<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Model as El;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cookie;

class Model extends El
{
    use SoftDeletes;

    protected $perPage = 3;
    protected $attributes = array();
    protected $dates = ['deleted_at'];
    protected $appends = ['slug', 'route'];
    public static $instances = array();

    public static function update_instances()
    {
        static::$instances[] = get_class();
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $per_page = Cookie::get('per_page_' . @class_basename(@get_called_class()));
        $this->perPage = $per_page ? $per_page : 20;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleter_id');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $class = get_class($model);
            $fillables = $model->getFillable();
            if (in_array('user_id', $fillables)) $model->user_id = auth()->id();
            if (in_array('sort', $fillables)) $model->sort = $class::max('sort') + 1;
            if (in_array('slug', $fillables)) $model->slug = slug($model->en_title);
        });
        static::created(function ($model) {

        });
        static::updating(function ($model) {
            $fillables = $model->getFillable();
            if (in_array('slug', $fillables)) $model->slug = slug($model->en_title);
        });
        static::updated(function ($model) {
        });
        static::deleting(function ($model) {
            $fillables = $model->getFillable();
            if (in_array('user_id', $fillables)) $model->deleter_id = auth()->id();
            $model->save();
        });
        static::deleted(function ($model) {
        });
        static::restoring(function ($model) {
        });
        static::restored(function ($model) {
        });
    }

    function getSlugAttribute()
    {
        if ($this->en_title) return slug($this->en_title);
        if ($this->ar_title) return slug($this->ar_title);
        if ($this->name) return slug($this->name);
        return '';
    }

    function getTitleAttribute()
    {
        if (in_array('title', $this->appends))
            return $this->attributes[app()->getLocale() . '_title'];
        return $this->attributes['title'];
    }


    function getDescriptionAttribute()
    {
        if (in_array('description', $this->appends))
            return @$this->attributes[app()->getLocale() . '_description'];
    }

    public function getRouteAttribute()
    {
        return $this->route_name ? urldecode(route($this->route_name, [$this->id, $this->slug])) : null;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeSorted($query, $order = 'desc')
    {
        return $query->orderBy('sort', $order);
    }
}
