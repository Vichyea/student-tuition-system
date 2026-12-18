<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Services\EligibilityService;
use App\Support\StudentFilters;
use Illuminate\Http\Request;

class EligibilityController extends Controller
{
    public function index(Request $request, EligibilityService $service)
    {
        $filters = StudentFilters::from($request);

        $status = (string) $request->input('status', '');
        if (! in_array($status, ['eligible', 'payment_required', 'not_eligible', 'pending'], true)) {
            $status = '';
        }

        $all = StudentFilters::query($filters)->get()->map(function ($student) use ($service) {
            $student->eligibility = $service->evaluate($student);

            return $student;
        });

        $counts = $all->countBy(fn ($student) => $student->eligibility['status']);

        $students = $status === ''
            ? $all
            : $all->filter(fn ($student) => $student->eligibility['status'] === $status)->values();

        $current = Semester::current();

        return view('admin.eligibility.index', StudentFilters::options() + [
            'students' => $students,
            'filters' => $filters,
            'shiftSummary' => StudentFilters::shiftSummary($students),
            'status' => $status,
            'counts' => $counts,
            'current' => $current,
            'next' => $current?->next(),
            'passing' => (float) config('school.passing_gpa'),
        ]);
    }
}
