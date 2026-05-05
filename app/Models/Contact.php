<?php

namespace App\Models;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'details',
        'ip',
        'seen',
        'deleter_id',
    ];

}
