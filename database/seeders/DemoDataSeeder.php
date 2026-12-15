<?php

namespace Database\Seeders;

use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\TuitionFee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $semesters = [];
        foreach ([[1, 'Spring 2026', false], [2, 'Fall 2026', true], [3, 'Spring 2027', false]] as [$seq, $name, $current]) {
            $semesters[$seq] = Semester::updateOrCreate(
                ['sequence' => $seq],
                ['name' => $name, 'is_current' => $current]
            );
        }

        $students = [
            ['Sok Dara', 'dara@school.test', 'STU-24001', 'Computer Science', 3.72, 500],
            ['Chan Sopheak', 'sopheak@school.test', 'STU-24002', 'Information Technology', 3.10, 200],
            ['Vann Srey', 'srey@school.test', 'STU-24003', 'Business Administration', 1.40, 500],
            ['Kim Pich', 'pich@school.test', 'STU-24004', 'Accountancy', 2.85, 0],
            ['Heng Rithy', 'rithy@school.test', 'STU-24005', 'Civil Engineering', null, 0],
        ];

        foreach ($students as [$name, $email, $code, $program, $gpa, $paid]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = Hash::make('student12345');
            $user->role = 'student';
            $user->save();

            $student = Student::updateOrCreate(
                ['user_id' => $user->id],
                ['student_code' => $code, 'program' => $program]
            );

            if ($gpa !== null) {
                Result::updateOrCreate(
                    ['student_id' => $student->id, 'semester_id' => $semesters[2]->id],
                    ['gpa' => $gpa]
                );
            }

            TuitionFee::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $semesters[2]->id],
                ['amount_due' => 500, 'amount_paid' => $paid]
            );

            TuitionFee::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $semesters[3]->id],
                ['amount_due' => 500, 'amount_paid' => 0]
            );
        }
    }
}
