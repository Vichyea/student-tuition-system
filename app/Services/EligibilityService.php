<?php

namespace App\Services;

use App\Models\Semester;
use App\Models\Student;

class EligibilityService
{
    public const PENDING = 'pending';
    public const NOT_ELIGIBLE = 'not_eligible';
    public const PAYMENT_REQUIRED = 'payment_required';
    public const ELIGIBLE = 'eligible';

    private const TEXT = [
        self::PENDING => ['Result pending', 'Waiting for the semester result to be published.'],
        self::NOT_ELIGIBLE => ['Not eligible', 'Follow the academic process.'],
        self::PAYMENT_REQUIRED => ['Payment required', 'Pay the outstanding fee before registration confirmation.'],
        self::ELIGIBLE => ['Eligible', 'Proceed with the registration and payment process.'],
    ];

    public function evaluate(Student $student): array
    {
        $current = Semester::current();

        $result = $current
            ? $student->results()->where('semester_id', $current->id)->first()
            : null;

        $outstanding = $current ? $this->outstanding($student, $current) : 0.0;

        $gpa = $result ? (float) $result->gpa : null;
        $passed = $gpa === null ? null : $gpa >= (float) config('school.passing_gpa');

        if ($passed === null) {
            $status = self::PENDING;
        } elseif ($passed === false) {
            $status = self::NOT_ELIGIBLE;
        } elseif ($outstanding > 0) {
            $status = self::PAYMENT_REQUIRED;
        } else {
            $status = self::ELIGIBLE;
        }

        return [
            'semester' => $current?->name,
            'gpa' => $gpa,
            'passed' => $passed,
            'outstanding' => $outstanding,
            'status' => $status,
            'label' => self::TEXT[$status][0],
            'message' => self::TEXT[$status][1],
        ];
    }

    public function outstanding(Student $student, Semester $current): float
    {
        return (float) $student->tuitionFees()
            ->whereHas('semester', fn ($q) => $q->where('sequence', '<=', $current->sequence))
            ->get()
            ->sum(fn ($fee) => (float) $fee->amount_due - (float) $fee->amount_paid);
    }
}
