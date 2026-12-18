<?php

namespace App\Http\Controllers\Student;

use App\Models\Semester;
use App\Services\EligibilityService;

class RegistrationController extends PortalController
{
    public function index(EligibilityService $eligibility)
    {
        $student = $this->student();

        return view('student.registration', [
            'student' => $student,
            'e' => $eligibility->evaluate($student),
            'next' => Semester::current()?->next(),
            'passing' => (float) config('school.passing_gpa'),
        ]);
    }
}
