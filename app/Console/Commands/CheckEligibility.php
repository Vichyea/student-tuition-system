<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Services\EligibilityService;
use Illuminate\Console\Command;

class CheckEligibility extends Command
{
    protected $signature = 'school:eligibility';

    protected $description = 'Show the eligibility status of every student';

    public function handle(EligibilityService $service): int
    {
        $rows = Student::with('user')->get()->map(function ($student) use ($service) {
            $r = $service->evaluate($student);

            return [
                $student->student_code,
                $student->user->name,
                $r['gpa'] === null ? '-' : number_format($r['gpa'], 2),
                '$' . number_format($r['outstanding'], 2),
                $r['label'],
            ];
        });

        $this->table(['Code', 'Name', 'GPA', 'Outstanding', 'Eligibility'], $rows);

        return self::SUCCESS;
    }
}
