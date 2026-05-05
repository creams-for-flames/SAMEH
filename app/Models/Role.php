<?php

namespace App\Models;

class Role extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'status',
        'deleter_id',

    ];

    public function routes()
    {
        return \DB::table('role_routes')->where('role_id', $this->id)->get();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}

