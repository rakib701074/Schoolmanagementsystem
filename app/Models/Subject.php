<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{

    protected $fillable = [
        'name',
        'code',
    ];
    public function teachers()
    {
        return $this->belongsToMany(
            Teacher::class,
            'teacher_subjects'
        );
    }

    public function classes()
    {
        return $this->belongsToMany(
            SchoolClass::class,
            'class_subjects'
        );
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }
}
