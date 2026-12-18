<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\Student;
use App\Models\TuitionFee;
use App\Support\StudentFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $semesters = Semester::orderBy('sequence')->get();
        $semester = $semesters->firstWhere('id', (int) $request->input('semester'))
            ?? Semester::current()
            ?? $semesters->first();

        $filters = StudentFilters::from($request);
        $students = StudentFilters::query($filters)->get();

        $fees = $semester
            ? TuitionFee::where('semester_id', $semester->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id')
            : collect();

        return view('admin.fees.index', StudentFilters::options() + compact('semesters', 'semester', 'students', 'fees', 'filters') + ['shiftSummary' => StudentFilters::shiftSummary($students)]);
    }

    // Set the same fee for every student that matches the current filters.
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'semester_id' => ['required', 'exists:semesters,id'],
            'amount' => ['required', 'numeric', 'min:0', 'max:100000', 'decimal:0,2'],
        ]);

        $filters = StudentFilters::from($request);
        $students = StudentFilters::query($filters)->get();
        $back = StudentFilters::queryString($filters, ['semester' => (int) $data['semester_id']]);

        if ($students->isEmpty()) {
            return redirect()->route('admin.fees.index', $back)
                ->withErrors(['amount' => 'No students match the current filters.']);
        }

        $paidMore = TuitionFee::where('semester_id', $data['semester_id'])
            ->whereIn('student_id', $students->pluck('id'))
            ->where('amount_paid', '>', $data['amount'])
            ->exists();

        if ($paidMore) {
            return redirect()->route('admin.fees.index', $back)
                ->withErrors(['amount' => 'The fee cannot be lower than what some of these students have already paid.']);
        }

        DB::transaction(function () use ($students, $data) {
            foreach ($students as $student) {
                TuitionFee::updateOrCreate(
                    ['student_id' => $student->id, 'semester_id' => $data['semester_id']],
                    ['amount_due' => $data['amount']]
                );
            }
        });

        return redirect()->route('admin.fees.index', $back)
            ->with('success', 'Tuition fee set to $' . number_format((float) $data['amount'], 2) . ' for ' . $students->count() . ' ' . ($students->count() === 1 ? 'student' : 'students') . '.');
    }

    // Save the fees typed into the grid.
    public function update(Request $request)
    {
        $data = $request->validate([
            'semester_id' => ['required', 'exists:semesters,id'],
            'due' => ['required', 'array'],
            'due.*' => ['nullable', 'numeric', 'min:0', 'max:100000', 'decimal:0,2'],
        ], [
            'due.*.numeric' => 'Each fee must be a number.',
            'due.*.min' => 'A fee cannot be negative.',
            'due.*.decimal' => 'A fee can have at most 2 decimal places.',
        ]);

        $semesterId = (int) $data['semester_id'];
        $back = StudentFilters::queryString(StudentFilters::from($request), ['semester' => $semesterId]);

        $ids = Student::whereIn('id', array_keys($data['due']))->pluck('id');
        $paid = TuitionFee::where('semester_id', $semesterId)->whereIn('student_id', $ids)->pluck('amount_paid', 'student_id');

        $errors = [];
        foreach ($ids as $id) {
            $value = $data['due'][$id] ?? null;

            if ($value !== null && $value !== '' && isset($paid[$id]) && (float) $value < (float) $paid[$id]) {
                $errors['due.' . $id] = 'A fee cannot be lower than the amount already paid ($' . number_format((float) $paid[$id], 2) . ').';
            }
        }

        if ($errors) {
            return redirect()->route('admin.fees.index', $back)->withErrors($errors)->withInput();
        }

        DB::transaction(function () use ($ids, $data, $semesterId) {
            foreach ($ids as $id) {
                $value = $data['due'][$id] ?? null;

                if ($value === null || $value === '') {
                    continue;
                }

                TuitionFee::updateOrCreate(
                    ['student_id' => $id, 'semester_id' => $semesterId],
                    ['amount_due' => $value]
                );
            }
        });

        return redirect()->route('admin.fees.index', $back)->with('success', 'Tuition fees saved.');
    }
}
