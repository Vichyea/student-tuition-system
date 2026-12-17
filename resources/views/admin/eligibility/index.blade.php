@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Eligibility Management')
@section('subtitle', 'See every student\'s result, fees, and eligibility for the next semester. Nothing is typed here: the system decides.')

@section('content')
    <div class="rules-card">
        <h3>How eligibility is decided ({{ $current?->name ?? 'current semester' }} → {{ $next?->name ?? 'next semester' }})</h3>
        <div class="rules-row"><x-status-badge status="not_eligible" /> GPA below {{ number_format($passing, 2) }} (Fail), whatever the fee balance</div>
        <div class="rules-row"><x-status-badge status="payment_required" /> GPA {{ number_format($passing, 2) }} or higher (Pass), but the fee balance is more than $0</div>
        <div class="rules-row"><x-status-badge status="eligible" /> GPA {{ number_format($passing, 2) }} or higher (Pass) and the fee balance is $0</div>
        <div class="rules-row"><x-status-badge status="pending" /> The semester result has not been entered yet</div>
    </div>

    <div class="summary-grid block">
        <x-summary-card tone="mint" icon="shield-check" label="Eligible" :value="$counts['eligible'] ?? 0" detail="Ready to register" />
        <x-summary-card tone="sand" icon="wallet2" label="Payment required" :value="$counts['payment_required'] ?? 0" detail="Passed, fees unpaid" />
        <x-summary-card tone="rose" icon="x-circle" label="Not eligible" :value="$counts['not_eligible'] ?? 0" detail="Did not pass" />
        <x-summary-card tone="lavender" icon="hourglass-split" label="Result pending" :value="$counts['pending'] ?? 0" detail="No result yet" />
    </div>

    <div class="section-heading">
        <h2>Student eligibility</h2>
        <form method="GET" action="{{ route('admin.eligibility.index') }}" class="toolbar">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <option value="eligible" @selected($status === 'eligible')>Eligible</option>
                <option value="payment_required" @selected($status === 'payment_required')>Payment required</option>
                <option value="not_eligible" @selected($status === 'not_eligible')>Not eligible</option>
                <option value="pending" @selected($status === 'pending')>Result pending</option>
            </select>
            @include('partials.filter-selects')
        </form>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Faculty / Department</th>
                    <th>GPA</th>
                    <th>Result</th>
                    <th>Outstanding</th>
                    <th style="width: 150px;">Eligibility</th>
                    <th>Next step</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $student)
                @php $e = $student->eligibility; @endphp
                <tr>
                    <td>
                        <div class="cell-name">{{ $student->user->name }}</div>
                        <div class="cell-sub">{{ $student->student_code }} · {{ $student->class_name }} · {{ $student->shift }}</div>
                    </td>
                    <td>
                        <div>{{ $student->department?->name ?? '—' }}</div>
                        <div class="cell-sub">{{ $student->faculty?->name ?? '—' }}</div>
                    </td>
                    <td>{{ $e['gpa'] === null ? '—' : number_format($e['gpa'], 2) }}</td>
                    <td>
                        @if ($e['passed'] === null)
                            <x-status-badge tone="neutral" label="No result" />
                        @elseif ($e['passed'])
                            <x-status-badge tone="positive" label="Pass" />
                        @else
                            <x-status-badge tone="critical" label="Fail" />
                        @endif
                    </td>
                    <td>${{ number_format($e['outstanding'], 2) }}</td>
                    <td><x-status-badge :status="$e['status']" /></td>
                    <td>{{ $e['message'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No students match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'record' : 'records' }}</div>
    </div>
@endsection
