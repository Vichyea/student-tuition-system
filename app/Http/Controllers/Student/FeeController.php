<?php

namespace App\Http\Controllers\Student;

use App\Models\Semester;
use App\Services\EligibilityService;

class FeeController extends PortalController
{
    public function index(EligibilityService $eligibility)
    {
        $student = $this->student();

        $fees = $student->tuitionFees()->with('semester')->get()
            ->sortByDesc(fn ($fee) => $fee->semester->sequence)
            ->values();

        $current = Semester::current();
        $next = $current?->next();

        return view('student.fees', [
            'student' => $student,
            'fees' => $fees,
            'current' => $current,
            'next' => $next,
            'nextFee' => $next ? $fees->firstWhere('semester_id', $next->id) : null,
            'e' => $eligibility->evaluate($student),
        ]);
    }
}
