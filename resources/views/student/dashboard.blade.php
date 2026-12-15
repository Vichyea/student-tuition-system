@extends('layouts.portal')

@section('portal', 'student')
@section('page_title', 'Student Dashboard')
@section('subtitle', 'See your academic standing, tuition balance, and next steps for registration.')

@section('content')
@php
    $gpaText = $e['gpa'] === null ? '—' : number_format($e['gpa'], 2);
    $gpaDetail = $e['passed'] === null
        ? 'Result not published yet'
        : ($e['passed'] ? 'Pass' : 'Fail') . ' · ' . $e['semester'];
    $owes = $e['outstanding'] > 0;
    $regTone = [
        'eligible' => 'mint',
        'payment_required' => 'sand',
        'not_eligible' => 'rose',
        'pending' => 'lavender',
    ][$e['status']];
@endphp

    <div class="section-heading">
        <h2>Semester snapshot</h2>
        <span class="pill">{{ $e['semester'] ?? 'No current semester' }}</span>
    </div>

    <div class="summary-grid block">
        <x-summary-card tone="lavender" icon="mortarboard" label="Semester GPA"
            :value="$gpaText" :detail="$gpaDetail" />

        <x-summary-card tone="sand" icon="wallet2" label="Tuition balance"
            :value="'$' . number_format($e['outstanding'], 2)"
            :detail="$owes ? 'Outstanding balance to pay' : (($e['semester'] ?? 'Current') . ' tuition paid')" />

        <x-summary-card :tone="$regTone" icon="shield-check" label="Registration"
            :value="$e['label']" :detail="$e['message']" />
    </div>

    <div class="section-heading">
        <h2>Your next steps</h2>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Details</th>
                    <th style="width: 150px;">Status</th>
                    <th style="width: 130px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="cell-name">Academic results</div>
                        <div class="cell-sub">{{ $e['semester'] ?? '—' }}</div>
                    </td>
                    <td>
                        {{ $e['gpa'] === null
                            ? 'Your result has not been published yet.'
                            : 'Your GPA is ' . number_format($e['gpa'], 2) . '. You ' . ($e['passed'] ? 'passed.' : 'did not pass.') }}
                    </td>
                    <td>
                        @if ($e['gpa'] === null)
                            <x-status-badge tone="neutral" label="Pending" />
                        @else
                            <x-status-badge tone="positive" label="Published" />
                        @endif
                    </td>
                    <td><a class="action-link" href="{{ url('/student/results') }}">View grades <i class="bi bi-arrow-right"></i></a></td>
                </tr>
                <tr>
                    <td>
                        <div class="cell-name">Tuition fees</div>
                        <div class="cell-sub">{{ $e['semester'] ?? '—' }}</div>
                    </td>
                    <td>Your tuition balance is ${{ number_format($e['outstanding'], 2) }}.</td>
                    <td>
                        @if ($owes)
                            <x-status-badge tone="warning" label="Unpaid" />
                        @else
                            <x-status-badge tone="positive" label="Paid" />
                        @endif
                    </td>
                    <td><a class="action-link" href="{{ url('/student/fees') }}">View tuition <i class="bi bi-arrow-right"></i></a></td>
                </tr>
                <tr>
                    <td>
                        <div class="cell-name">Next semester registration</div>
                        <div class="cell-sub">{{ $next?->name ?? '—' }}</div>
                    </td>
                    <td>{{ $e['message'] }}</td>
                    <td><x-status-badge :status="$e['status']" /></td>
                    <td><a class="action-link" href="{{ url('/student/registration') }}">View status <i class="bi bi-arrow-right"></i></a></td>
                </tr>
            </tbody>
        </table>
        <div class="records-footer">3 records</div>
    </div>
@endsection
