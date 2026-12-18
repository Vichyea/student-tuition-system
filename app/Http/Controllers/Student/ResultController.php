<?php

namespace App\Http\Controllers\Student;

use App\Services\EligibilityService;

class ResultController extends PortalController
{
    public function index(EligibilityService $eligibility)
    {
        $student = $this->student();

        $results = $student->results()->with('semester')->get()
            ->sortByDesc(fn ($result) => $result->semester->sequence)
            ->values();

        return view('student.results', [
            'student' => $student,
            'results' => $results,
            'e' => $eligibility->evaluate($student),
            'passing' => (float) config('school.passing_gpa'),
        ]);
    }
}
