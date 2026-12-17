@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Overview Dashboard')
@section('subtitle', 'Monitor student enrollment, academic progress, and tuition in one place.')

@section('content')
    <div class="section-heading">
        <h2>University snapshot</h2>
        <span class="pill">{{ $current?->name ?? 'No current semester' }}</span>
    </div>

    <div class="summary-grid block">
        <x-summary-card tone="lavender" icon="mortarboard" label="Enrolled students"
            :value="number_format($students->count())"
            :detail="'Across ' . $facultyCount . ($facultyCount === 1 ? ' faculty' : ' faculties')" />

        <x-summary-card tone="sand" icon="wallet2" label="Tuition collected"
            :value="'$' . number_format($collected, 2)"
            :detail="($current?->name ?? 'Current semester') . ' collections'" />

        <x-summary-card tone="mint" icon="shield-check" label="Eligible to register"
            :value="number_format($eligibleCount)"
            :detail="'Cleared for ' . ($next?->name ?? 'next semester')" />

        <x-summary-card tone="rose" icon="clock" label="Payment required"
            :value="number_format($paymentRequiredCount)"
            detail="Passed, but fees are still unpaid" />
    </div>

    <div class="section-heading">
        <h2>Student status overview</h2>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Faculty / Department</th>
                    <th>GPA</th>
                    <th>Outstanding</th>
                    <th style="width: 160px;">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>
                        <div class="cell-name">{{ $student->user->name }}</div>
                        <div class="cell-sub">{{ $student->student_code }}</div>
                    </td>
                    <td>
                        <div>{{ $student->department?->name ?? '—' }}</div>
                        <div class="cell-sub">{{ $student->faculty?->name ?? '—' }}</div>
                    </td>
                    <td>{{ $student->eligibility['gpa'] === null ? '—' : number_format($student->eligibility['gpa'], 2) }}</td>
                    <td>${{ number_format($student->eligibility['outstanding'], 2) }}</td>
                    <td><x-status-badge :status="$student->eligibility['status']" /></td>
                </tr>
            @empty
                <tr><td colspan="5">No students yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'record' : 'records' }}</div>
    </div>
@endsection
