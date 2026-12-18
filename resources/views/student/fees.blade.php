@extends('layouts.portal')

@section('portal', 'student')
@section('page_title', 'My Tuition Fees')
@section('subtitle', 'See your tuition fees, what you have paid, and what is still outstanding.')

@section('content')
    <div class="section-heading">
        <h2>Tuition snapshot</h2>
        <span class="pill">{{ $current?->name ?? 'No current semester' }}</span>
    </div>

    <div class="summary-grid block">
        <x-summary-card tone="sand" icon="wallet2" label="Outstanding balance"
            :value="'$' . number_format($e['outstanding'], 2)"
            :detail="$e['outstanding'] > 0 ? 'Please pay before registering' : 'Nothing to pay'" />

        <x-summary-card tone="lavender" icon="calendar3"
            :label="'Tuition for ' . ($next?->name ?? 'next semester')"
            :value="$nextFee ? '$' . number_format((float) $nextFee->amount_due, 2) : 'Not set yet'"
            :detail="$nextFee ? 'Due next semester' : 'The school has not set this fee yet'" />

        <x-summary-card :tone="$e['outstanding'] > 0 ? 'rose' : 'mint'" icon="receipt" label="Payment status"
            :value="$e['outstanding'] > 0 ? 'Unpaid balance' : 'Paid'"
            :detail="$e['outstanding'] > 0 ? 'Your balance affects registration' : 'You have no outstanding fees'" />
    </div>

    <div class="section-heading">
        <h2>Fees by semester</h2>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>Fee</th>
                    <th>Paid</th>
                    <th>Balance</th>
                    <th style="width: 150px;">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($fees as $fee)
                @php
                    $due = (float) $fee->amount_due;
                    $paid = (float) $fee->amount_paid;
                    $balance = $due - $paid;
                    $upcoming = $current && $fee->semester->sequence > $current->sequence;

                    if ($upcoming) {
                        [$tone, $label] = ['neutral', 'Upcoming'];
                    } elseif ($balance <= 0) {
                        [$tone, $label] = ['positive', 'Paid'];
                    } elseif ($paid > 0) {
                        [$tone, $label] = ['warning', 'Partly paid'];
                    } else {
                        [$tone, $label] = ['warning', 'Unpaid'];
                    }
                @endphp
                <tr>
                    <td>
                        <div class="cell-name">{{ $fee->semester->name }}</div>
                        @if ($fee->semester->is_current)
                            <div class="cell-sub">Current semester</div>
                        @endif
                    </td>
                    <td>${{ number_format($due, 2) }}</td>
                    <td>${{ number_format($paid, 2) }}</td>
                    <td>${{ number_format(max($balance, 0), 2) }}</td>
                    <td><x-status-badge :tone="$tone" :label="$label" /></td>
                </tr>
            @empty
                <tr><td colspan="5">No tuition fees have been set for you yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">Online payment and payment history will be available in the next phase.</div>
    </div>
@endsection
