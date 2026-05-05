<?php

namespace App\Models;

class Details extends Model
{
    protected $fillable = [
        'entity_id',
        'entity_type',
        'ar_body',
        'en_body',
    ];


    function getBodyAttribute()
    {
        return @$this->attributes[app()->getLocale() . '_body'];
    }
}
