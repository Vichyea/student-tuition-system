@extends('layouts.portal')

@section('portal', 'student')
@section('page_title', 'My Academic Results')
@section('subtitle', 'Your semester GPA and whether you passed.')

@section('content')
@php
    $gpaText = $e['gpa'] === null ? '—' : number_format($e['gpa'], 2);

    if ($e['passed'] === null) {
        [$resultTone, $resultLabel, $resultDetail] = ['lavender', 'Pending', 'Your result has not been published yet'];
    } elseif ($e['passed']) {
        [$resultTone, $resultLabel, $resultDetail] = ['mint', 'Pass', 'Your GPA is at or above the pass mark'];
    } else {
        [$resultTone, $resultLabel, $resultDetail] = ['rose', 'Fail', 'Your GPA is below the pass mark'];
    }
@endphp

    <div class="section-heading">
        <h2>Current semester</h2>
        <span class="pill">{{ $e['semester'] ?? 'No current semester' }}</span>
    </div>

    <div class="summary-grid block">
        <x-summary-card tone="lavender" icon="mortarboard" label="Semester GPA" :value="$gpaText" :detail="$e['semester'] ?? 'No current semester'" />
        <x-summary-card :tone="$resultTone" icon="award" label="Result" :value="$resultLabel" :detail="$resultDetail" />
        <x-summary-card tone="sand" icon="flag" label="Pass mark" :value="number_format($passing, 2)" detail="Minimum GPA to pass (scale 0.00 to 4.00)" />
    </div>

    <div class="section-heading">
        <h2>All results</h2>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>GPA</th>
                    <th style="width: 160px;">Result</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($results as $result)
                @php $passed = (float) $result->gpa >= $passing; @endphp
                <tr>
                    <td>
                        <div class="cell-name">{{ $result->semester->name }}</div>
                        @if ($result->semester->is_current)
                            <div class="cell-sub">Current semester</div>
                        @endif
                    </td>
                    <td>{{ number_format((float) $result->gpa, 2) }}</td>
                    <td>
                        <x-status-badge :tone="$passed ? 'positive' : 'critical'" :label="$passed ? 'Pass' : 'Fail'" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">No results have been published yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">{{ $results->count() }} {{ $results->count() === 1 ? 'record' : 'records' }}</div>
    </div>
@endsection
