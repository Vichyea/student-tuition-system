<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Support\StudentFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $current = Semester::current();
        $filters = StudentFilters::from($request);
        $students = StudentFilters::query($filters)->get();

        $results = $current
            ? Result::where('semester_id', $current->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->pluck('gpa', 'student_id')
            : collect();

        return view('admin.results.index', StudentFilters::options() + [
            'current' => $current,
            'students' => $students,
            'results' => $results,
            'filters' => $filters,
            'shiftSummary' => StudentFilters::shiftSummary($students),
            'passing' => (float) config('school.passing_gpa'),
            'maxGpa' => (float) config('school.max_gpa'),
        ]);
    }

    public function store(Request $request)
    {
        $current = Semester::current();
        abort_if(! $current, 404, 'There is no current semester.');

        $max = (float) config('school.max_gpa');

        $data = $request->validate([
            'gpa' => ['required', 'array'],
            'gpa.*' => ['nullable', 'numeric', 'between:0,' . $max, 'decimal:0,2'],
        ], [
            'gpa.*.numeric' => 'Each GPA must be a number.',
            'gpa.*.between' => 'Each GPA must be between 0.00 and ' . number_format($max, 2) . '.',
            'gpa.*.decimal' => 'A GPA can have at most 2 decimal places.',
        ]);

        $ids = Student::whereIn('id', array_keys($data['gpa']))->pluck('id');

        DB::transaction(function () use ($ids, $data, $current) {
            foreach ($ids as $id) {
                $value = $data['gpa'][$id] ?? null;

                if ($value === null || $value === '') {
                    // An empty box means "no result yet".
                    Result::where('student_id', $id)->where('semester_id', $current->id)->delete();
                } else {
                    Result::updateOrCreate(
                        ['student_id' => $id, 'semester_id' => $current->id],
                        ['gpa' => $value]
                    );
                }
            }
        });

        return redirect()
            ->route('admin.results.index', StudentFilters::queryString(StudentFilters::from($request)))
            ->with('success', 'Results saved for ' . $current->name . '.');
    }
}
