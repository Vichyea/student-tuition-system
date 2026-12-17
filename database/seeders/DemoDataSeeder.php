<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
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
        $this->call(FacultySeeder::class);

        $semesters = [];
        foreach ([[1, 'Spring 2026', false], [2, 'Fall 2026', true], [3, 'Spring 2027', false]] as [$seq, $name, $current]) {
            $semesters[$seq] = Semester::updateOrCreate(
                ['sequence' => $seq],
                ['name' => $name, 'is_current' => $current]
            );
        }

        // name, email, student ID, faculty, department, year, class, shift, GPA, amount paid
        $students = [
            ['Sok Dara', 'dara@school.test', 'STU-24001', 'Faculty of Science', 'Computer Science', 3, 'CS-Y3-M', 'M', 3.72, 500],
            ['Chan Sopheak', 'sopheak@school.test', 'STU-24002', 'Faculty of Engineering', 'Information Technology Engineering', 2, 'ITE-Y2-A', 'A', 3.10, 200],
            ['Vann Srey', 'srey@school.test', 'STU-24003', 'Faculty of Social Science and Humanities', 'International Business Management', 1, 'IBM-Y1-N', 'N', 1.40, 500],
            ['Kim Pich', 'pich@school.test', 'STU-24004', 'Faculty of Development Studies', 'Economic Development', 4, 'ECD-Y4-M', 'M', 2.85, 0],
            ['Heng Rithy', 'rithy@school.test', 'STU-24005', 'Institute of Foreign Languages', 'English', 2, 'ENG-Y2-A', 'A', null, 0],
        ];

        foreach ($students as [$name, $email, $code, $facultyName, $departmentName, $year, $class, $shift, $gpa, $paid]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = Hash::make('student12345');
            $user->role = 'student';
            $user->save();

            $faculty = Faculty::where('name', $facultyName)->first();
            $department = Department::where('faculty_id', $faculty->id)->where('name', $departmentName)->first();

            $student = Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'student_code' => $code,
                    'faculty_id' => $faculty->id,
                    'department_id' => $department->id,
                    'year' => $year,
                    'class_name' => $class,
                    'shift' => $shift,
                ]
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
