<?php

namespace App\Models;

class Subscriber extends Model
{
    protected $fillable = [
        'name',
        'email',
        'status',
        'deleter_id',
        'hash',
    ];

}
