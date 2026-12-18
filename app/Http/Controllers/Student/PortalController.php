<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;

abstract class PortalController extends Controller
{
    // The student record of the logged-in user. Admins have none, so they get a 403 here.
    protected function student(): Student
    {
        $student = Student::with(['user', 'faculty', 'department'])->where('user_id', auth()->id())->first();

        abort_if(! $student, 403, 'This page is for students only.');

        return $student;
    }
}
