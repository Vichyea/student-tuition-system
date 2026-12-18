@extends('layouts.portal')

@section('portal', 'student')
@section('page_title', 'Next Semester Registration')
@section('subtitle', 'Check whether you can register for the next semester.')

@section('content')
@php
    $tone = ['eligible' => 'mint', 'payment_required' => 'sand', 'not_eligible' => 'rose', 'pending' => 'lavender'][$e['status']];

    if ($e['passed'] === null) {
        [$passTone, $passLabel] = ['neutral', 'Pending'];
    } elseif ($e['passed']) {
        [$passTone, $passLabel] = ['positive', 'Passed'];
    } else {
        [$passTone, $passLabel] = ['critical', 'Failed'];
    }

    $cleared = $e['outstanding'] <= 0;
@endphp

    <div class="section-heading">
        <h2>Your eligibility</h2>
        <span class="pill">{{ $e['semester'] ?? 'Current' }} → {{ $next?->name ?? 'next semester' }}</span>
    </div>

    <div class="summary-grid block">
        <x-summary-card :tone="$tone" icon="shield-check" label="Eligibility" :value="$e['label']" :detail="$e['message']" />
    </div>

    <div class="section-heading">
        <h2>What is checked</h2>
    </div>

    <div class="records block">
        <table>
            <thead>
                <tr>
                    <th>Requirement</th>
                    <th style="width: 160px;">Your status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><div class="cell-name">Pass {{ $e['semester'] ?? 'the current semester' }}</div></td>
                    <td><x-status-badge :tone="$passTone" :label="$passLabel" /></td>
                    <td>
                        {{ $e['gpa'] === null
                            ? 'Your result has not been published yet.'
                            : 'Your GPA is ' . number_format($e['gpa'], 2) . '. The pass mark is ' . number_format($passing, 2) . '.' }}
                    </td>
                </tr>
                <tr>
                    <td><div class="cell-name">No outstanding tuition fees</div></td>
                    <td>
                        @if ($cleared)
                            <x-status-badge tone="positive" label="Cleared" />
                        @else
                            <x-status-badge tone="warning" :label="'$' . number_format($e['outstanding'], 2) . ' due'" />
                        @endif
                    </td>
                    <td>
                        {{ $cleared
                            ? 'You have no unpaid tuition fees.'
                            : 'Your tuition balance must be $0 before you can register.' }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="form-actions" style="align-items: center;">
        <button type="button" class="btn-dark-pill" disabled>Confirm registration</button>
        <span class="field-hint">Registration confirmation will be available in the next phase.</span>
    </div>
@endsection
