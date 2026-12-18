<?php

namespace Database\Seeders;

use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\TuitionFee;
use Illuminate\Database\Seeder;

class HistoryDataSeeder extends Seeder
{
    // Last semester (Spring 2026): every student passed and paid in full.
    public function run(): void
    {
        $spring = Semester::where('sequence', 1)->first();

        if (! $spring) {
            return;
        }

        $history = [
            'STU-24001' => 3.50,
            'STU-24002' => 2.90,
            'STU-24003' => 2.20,
            'STU-24004' => 3.05,
            'STU-24005' => 2.75,
        ];

        foreach ($history as $code => $gpa) {
            $student = Student::where('student_code', $code)->first();

            if (! $student) {
                continue;
            }

            Result::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $spring->id],
                ['gpa' => $gpa]
            );

            TuitionFee::updateOrCreate(
                ['student_id' => $student->id, 'semester_id' => $spring->id],
                ['amount_due' => 500, 'amount_paid' => 500]
            );
        }
    }
}
