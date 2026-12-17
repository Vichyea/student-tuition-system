<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'student_code', 'faculty_id', 'department_id', 'year', 'class_name', 'shift',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function tuitionFees()
    {
        return $this->hasMany(TuitionFee::class);
    }

    public function getShiftLabelAttribute(): string
    {
        return config('school.shifts.' . $this->shift, (string) $this->shift);
    }
}
