<?php

namespace App\Support;

use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentFilters
{
    // Reads and cleans the filters (faculty, year, class, shift) from a GET or POST request.
    public static function from(Request $request): array
    {
        $faculty = (int) $request->input('faculty', 0);
        $year = (string) $request->input('year', '');
        $class = trim((string) $request->input('class', ''));
        $shift = (string) $request->input('shift', '');

        return [
            'faculty' => Faculty::whereKey($faculty)->exists() ? $faculty : 0,
            'year' => in_array((int) $year, config('school.years'), true) ? $year : '',
            'class' => $class,
            'shift' => array_key_exists($shift, config('school.shifts')) ? $shift : '',
        ];
    }

    public static function query(array $filters)
    {
        return Student::with(['user', 'faculty', 'department'])
            ->when($filters['faculty'] > 0, fn ($q) => $q->where('faculty_id', $filters['faculty']))
            ->when($filters['year'] !== '', fn ($q) => $q->where('year', (int) $filters['year']))
            ->when($filters['class'] !== '', fn ($q) => $q->where('class_name', $filters['class']))
            ->when($filters['shift'] !== '', fn ($q) => $q->where('shift', $filters['shift']))
            ->orderBy('student_code');
    }

    // Choices for the filter dropdowns.
    public static function options(): array
    {
        return [
            'faculties' => Faculty::orderBy('id')->get(),
            'classes' => Student::whereNotNull('class_name')->distinct()->orderBy('class_name')->pluck('class_name'),
        ];
    }

    // Query-string array without the empty filters, used when redirecting back to a page.
    public static function queryString(array $filters, array $extra = []): array
    {
        return array_filter($extra + $filters, fn ($value) => $value !== '' && $value !== 0 && $value !== null);
    }
}
