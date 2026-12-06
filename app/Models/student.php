<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    //student table
    public $table = 'student';
    public $fillable = ['name', 'email', 'phone', 'address', 'course_id'];
}
