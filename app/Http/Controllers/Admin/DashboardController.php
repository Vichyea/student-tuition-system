<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Student;
use App\Models\TuitionFee;
use App\Services\EligibilityService;

class DashboardController extends Controller
{
    public function index(EligibilityService $eligibility)
    {
        $current = Semester::current();
        $next = $current?->next();

        $students = Student::with(['user', 'faculty', 'department'])->orderBy('student_code')->get()
            ->map(function ($student) use ($eligibility) {
                $student->eligibility = $eligibility->evaluate($student);

                return $student;
            });

        $collected = $current
            ? (float) TuitionFee::where('semester_id', $current->id)->sum('amount_paid')
            : 0.0;

        return view('admin.dashboard', [
            'current' => $current,
            'next' => $next,
            'students' => $students,
            'facultyCount' => $students->pluck('faculty_id')->filter()->unique()->count(),
            'collected' => $collected,
            'eligibleCount' => $students->filter(fn ($s) => $s->eligibility['status'] === 'eligible')->count(),
            'paymentRequiredCount' => $students->filter(fn ($s) => $s->eligibility['status'] === 'payment_required')->count(),
        ]);
    }
}
