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

    // "M1" -> "M", "a2" -> "A". Returns null if the first letter is not a valid shift.
    public static function shiftFromClass(?string $class): ?string
    {
        $letter = strtoupper(substr(trim((string) $class), 0, 1));

        return array_key_exists($letter, config('school.shifts')) ? $letter : null;
    }

    public function getShiftLabelAttribute(): string
    {
        return config('school.shifts.' . $this->shift, (string) $this->shift);
    }
}
