@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Academic Results')
@section('subtitle', 'Enter the semester GPA for each student. Pass or Fail is decided automatically.')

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

    @if (! $current)
        <div class="flash flash--error">There is no current semester. Results can only be entered for the current semester.</div>
    @else
        <div class="section-heading">
            <h2>{{ $current->name }}</h2>
            <form method="GET" action="{{ route('admin.results.index') }}" class="toolbar">
                @include('partials.filter-selects')
            </form>
        </div>
        <div class="rule-note">Pass mark: GPA {{ number_format($passing, 2) }} or higher. GPA scale: 0.00 to {{ number_format($maxGpa, 2) }}. Leave a box empty if the result is not ready.</div>

        <form method="POST" action="{{ route('admin.results.store') }}">
            @csrf
            @include('partials.filter-hidden')

            <div class="records">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Faculty / Department</th>
                            <th>Class · Shift</th>
                            <th style="width: 140px;">GPA</th>
                            <th style="width: 130px;">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($students as $student)
                        @php
                            $saved = $results[$student->id] ?? null;
                            $value = old('gpa.' . $student->id, $saved === null ? '' : number_format((float) $saved, 2, '.', ''));
                            $hasValue = $value !== '' && $value !== null;
                            $isPass = $hasValue && (float) $value >= $passing;
                            $tone = ! $hasValue ? 'neutral' : ($isPass ? 'positive' : 'critical');
                            $label = ! $hasValue ? 'No result' : ($isPass ? 'Pass' : 'Fail');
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
                            <td>{{ $student->class_name }} · {{ $student->shift }}</td>
                            <td>
                                <input type="number" step="0.01" min="0" max="{{ $maxGpa }}"
                                       name="gpa[{{ $student->id }}]" value="{{ $value }}"
                                       data-id="{{ $student->id }}"
                                       class="form-input gpa-input @error('gpa.' . $student->id) is-invalid @enderror">
                            </td>
                            <td><span class="status-badge status-badge--{{ $tone }}" data-badge="{{ $student->id }}">{{ $label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No students match these filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'student' : 'students' }} shown</div>
            </div>

            @if ($students->isNotEmpty())
                <div class="form-actions">
                    <button type="submit" class="btn-dark-pill">Save results</button>
                </div>
            @endif
        </form>

        <script>
        (function () {
            var passing = @json($passing);

            function setBadge(el, tone, label) {
                el.className = 'status-badge status-badge--' + tone;
                el.textContent = label;
            }

            document.querySelectorAll('.gpa-input').forEach(function (input) {
                var badge = document.querySelector('[data-badge="' + input.dataset.id + '"]');

                input.addEventListener('input', function () {
                    var raw = input.value.trim();
                    var number = parseFloat(raw);

                    if (raw === '' || isNaN(number)) {
                        setBadge(badge, 'neutral', 'No result');
                    } else if (number >= passing) {
                        setBadge(badge, 'positive', 'Pass');
                    } else {
                        setBadge(badge, 'critical', 'Fail');
                    }
                });
            });
        })();
        </script>
    @endif
@endsection
