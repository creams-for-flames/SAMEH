<?php

namespace App\Models;

class File extends Model
{
    protected $fillable = ['name', 'original_name', 'status', 'user_id', 'path', 'size', 'ext', 'type', 'deleter_id'];

}
