<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Student;
use App\Services\EligibilityService;

class DashboardController extends Controller
{
    public function index(EligibilityService $eligibility)
    {
        $student = Student::with('user')->where('user_id', auth()->id())->first();

        abort_if(! $student, 403, 'This page is for students only.');

        return view('student.dashboard', [
            'student' => $student,
            'e' => $eligibility->evaluate($student),
            'next' => Semester::current()?->next(),
        ]);
    }
}
