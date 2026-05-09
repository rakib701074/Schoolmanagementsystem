<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents'; // safe side

    protected $fillable = [
        'user_id',
        'father_name',
        'mother_name',
        'occupation',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->hasMany(
            Student::class,
            'parent_id'
        );
    }
}
