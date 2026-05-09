<?php

namespace App\Models;

use  App\Models\Classes;
use  App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{

    protected $fillable = [
        'user_id',
        'teacher_code',
        'gender',
        'dob',
        'joining_date',
        'qualification',
        'experience',
        'salary',
        'photo',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->hasMany(
            SchoolClass::class,
            'class_teacher_id'
        );
    }

    public function subjects()
    {
        return $this->belongsToMany(
            Subject::class,
            'teacher_subjects'
        );
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
