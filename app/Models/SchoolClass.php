<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    // protected $table = 'school_classes';

    protected $fillable = [
        'name',
        'section',
        'class_teacher_id',
    ];

    public function students()
    {
        return $this->hasMany(
            Student::class,
            'school_class_id'
        );
    }

    public function classTeacher()
    {
        return $this->belongsTo(
            Teacher::class,
            'class_teacher_id'
        );
    }

    public function subjects()
    {
        return $this->belongsToMany(
            Subject::class,
            'class_subjects'
        );
    }

    public function timetables()
    {
        return $this->hasMany(
            Timetable::class,
            'school_class_id'
        );
    }
}
