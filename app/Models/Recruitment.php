<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recruitment extends Model
{
    use HasFactory;
    public $route_name = 'post';
    protected $fillable = [
        'sort',
        'ar_title',
        'en_title',
        'ar_career_field',
        'en_career_field',
        'status',
        'ar_description',
        'en_description',
        'views',
        'time_type',
        'ar_city',
        'en_city',
        'user_id',
        'deleter_id',
    ];
    protected $appends = ['title', 'description', 'career_field', 'city'];


    public function details()
    {
        return $this->morphOne(Details::class, 'entity');
    }

    /**
     * Get all of the comments for the Recruitment
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'recruitment_id', 'id');
    }

    function getCareerFieldAttribute()
    {
        if (in_array('career_field', $this->appends))
            return $this->attributes[app()->getLocale() . '_career_field'];
        return $this->attributes['career_field'];
    }

    function getCityAttribute()
    {
        if (in_array('city', $this->appends))
            return $this->attributes[app()->getLocale() . '_city'];
        return $this->attributes['city'];
    }

}
