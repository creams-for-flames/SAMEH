<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;
    protected $fillable = [
        'full_name' ,
        'nationality' ,
        'email' ,
        'mobile' ,
        'birth_date' ,
        'gender' , 
        'qualification', 
        'job_title',
        'specialization',
        'cv_link',
        'cv_file',
        'category_id',
        'experience',
        'recruitment_id'
    ];
}
