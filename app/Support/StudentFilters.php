<?php

namespace App\Support;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class StudentFilters
{
    // Reads and cleans the filters (faculty, department, year, class) from a GET or POST request.
    public static function from(Request $request): array
    {
        $faculty = (int) $request->input('faculty', 0);
        $department = (int) $request->input('department', 0);
        $year = (string) $request->input('year', '');
        $class = strtoupper(trim((string) $request->input('class', '')));

        // If the department does not belong to the chosen faculty, every page shows an error
        // message. The filters are still applied together, so no student can match.
        view()->share('filterError', self::mismatch($request));

        return [
            'faculty' => Faculty::whereKey($faculty)->exists() ? $faculty : 0,
            'department' => Department::whereKey($department)->exists() ? $department : 0,
            'year' => in_array((int) $year, config('school.years'), true) ? $year : '',
            'class' => $class,
        ];
    }

    // Returns an error message when the chosen department is not part of the chosen faculty.
    public static function mismatch(Request $request): ?string
    {
        $facultyId = (int) $request->input('faculty', 0);
        $departmentId = (int) $request->input('department', 0);

        if ($facultyId <= 0 || $departmentId <= 0) {
            return null;
        }

        $faculty = Faculty::find($facultyId);
        $department = Department::with('faculty')->find($departmentId);

        if (! $faculty || ! $department || $department->faculty_id === $faculty->id) {
            return null;
        }

        return "{$department->name} belongs to {$department->faculty->name}, not {$faculty->name}. "
            . 'Choose a department of the selected faculty, or clear the filters.';
    }

    public static function query(array $filters)
    {
        return Student::with(['user', 'faculty', 'department'])
            ->when($filters['faculty'] > 0, fn ($q) => $q->where('faculty_id', $filters['faculty']))
            ->when($filters['department'] > 0, fn ($q) => $q->where('department_id', $filters['department']))
            ->when($filters['year'] !== '', fn ($q) => $q->where('year', (int) $filters['year']))
            ->when($filters['class'] !== '', fn ($q) => $q->where('class_name', $filters['class']))
            ->orderBy('student_code');
    }

    // Choices for the filter dropdowns.
    public static function options(): array
    {
        $shiftOrder = array_keys(config('school.shifts'));

        $classes = Student::whereNotNull('class_name')->distinct()->pluck('class_name')
            ->sortBy(fn ($class) => sprintf(
                '%d-%03d',
                (int) array_search(strtoupper(substr($class, 0, 1)), $shiftOrder),
                (int) substr($class, 1)
            ))
            ->values();

        return [
            'faculties' => Faculty::orderBy('id')->get(),
            'departments' => Department::orderBy('name')->get(),
            'classes' => $classes,
        ];
    }

    // The description shown above the tables: each shift, its classes and how many students.
    public static function shiftSummary(Collection $students): array
    {
        $summary = [];

        foreach (config('school.shifts') as $code => $label) {
            $inShift = $students->where('shift', $code);

            if ($inShift->isEmpty()) {
                continue;
            }

            $summary[] = [
                'code' => $code,
                'label' => $label,
                'classes' => $inShift->pluck('class_name')->unique()->sortBy(fn ($class) => (int) substr($class, 1))->values()->all(),
                'count' => $inShift->count(),
            ];
        }

        return $summary;
    }

    // Query-string array without the empty filters, used when redirecting back to a page.
    public static function queryString(array $filters, array $extra = []): array
    {
        return array_filter($extra + $filters, fn ($value) => $value !== '' && $value !== 0 && $value !== null);
    }
}
