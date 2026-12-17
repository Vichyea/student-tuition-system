@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Tuition Fee Management')
@section('subtitle', 'Set the tuition fee for a semester, for a whole group or for one student.')

@section('content')
    @if (session('success'))
        <div class="flash flash--success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash flash--error">
            @foreach (collect($errors->all())->unique() as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    @if (! $semester)
        <div class="flash flash--error">There are no semesters yet.</div>
    @else
        <div class="section-heading">
            <h2>Fees by semester</h2>
            <form method="GET" action="{{ route('admin.fees.index') }}" class="toolbar">
                <select name="semester" class="filter-select" onchange="this.form.submit()">
                    @foreach ($semesters as $s)
                        <option value="{{ $s->id }}" @selected($s->id === $semester->id)>{{ $s->name }}{{ $s->is_current ? ' (current)' : '' }}</option>
                    @endforeach
                </select>
                @include('partials.filter-selects')
            </form>
        </div>

        <form method="POST" action="{{ route('admin.fees.bulk') }}" class="bulk-bar">
            @csrf
            <input type="hidden" name="semester_id" value="{{ $semester->id }}">
            @include('partials.filter-hidden')

            <div>
                <strong>Set the same fee for the {{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }} shown</strong>
                <div class="field-hint">Use the filters above to choose who gets it, for example one faculty or one shift.</div>
            </div>
            <div class="input-with-button">
                <input type="number" name="amount" step="0.01" min="0" placeholder="e.g. 500" required
                       class="form-input" value="{{ old('amount') }}">
                <button type="submit" class="btn-dark-pill">Apply fee</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.fees.update') }}">
            @csrf
            <input type="hidden" name="semester_id" value="{{ $semester->id }}">
            @include('partials.filter-hidden')

            <div class="records">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Faculty / Department</th>
                            <th style="width: 150px;">Fee due ($)</th>
                            <th style="width: 110px;">Paid</th>
                            <th style="width: 110px;">Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($students as $student)
                        @php
                            $fee = $fees[$student->id] ?? null;
                            $value = old('due.' . $student->id, $fee ? number_format((float) $fee->amount_due, 2, '.', '') : '');
                        @endphp
                        <tr>
                            <td>
                                <div class="cell-name">{{ $student->user->name }}</div>
                                <div class="cell-sub">{{ $student->student_code }}</div>
                            </td>
                            <td>
                                <div>{{ $student->department?->name ?? '—' }}</div>
                                <div class="cell-sub">{{ $student->faculty?->name ?? '—' }}</div>
                            </td>
                            <td>
                                <input type="number" step="0.01" min="0" name="due[{{ $student->id }}]" value="{{ $value }}"
                                       class="form-input gpa-input @error('due.' . $student->id) is-invalid @enderror"
                                       placeholder="Not set">
                            </td>
                            <td>${{ number_format((float) ($fee->amount_paid ?? 0), 2) }}</td>
                            <td>{{ $fee ? '$' . number_format($fee->amount_due - $fee->amount_paid, 2) : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No students match these filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }} shown. Payments are recorded in Payment Management (coming soon).</div>
            </div>

            @if ($students->isNotEmpty())
                <div class="form-actions">
                    <button type="submit" class="btn-dark-pill">Save fees</button>
                </div>
            @endif
        </form>
    @endif
@endsection
