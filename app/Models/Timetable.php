<?php

namespace App\Models;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{

    protected $fillable = [
        'school_class_id',
        'subject_id',
        'teacher_id',
        'day',
        'start_time',
        'end_time',
    ];
    public function schoolClass()
    {
        return $this->belongsTo(
            SchoolClass::class,
            'school_class_id'
        );
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
