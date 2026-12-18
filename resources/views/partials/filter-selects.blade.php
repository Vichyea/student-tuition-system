{{-- Needs: $filters, $faculties, $departments, $classes. Place inside a GET form. --}}
@php
    $listed = $filters['faculty'] > 0 ? $departments->where('faculty_id', $filters['faculty']) : collect();

    // A department picked earlier that does not belong to the chosen faculty.
    $stray = ($filters['faculty'] > 0 && $filters['department'] > 0 && ! $listed->contains('id', $filters['department']))
        ? $departments->firstWhere('id', $filters['department'])
        : null;
@endphp

<select name="faculty" class="filter-select" onchange="this.form.submit()">
    <option value="">All faculties</option>
    @foreach ($faculties as $faculty)
        <option value="{{ $faculty->id }}" @selected($filters['faculty'] === $faculty->id)>{{ $faculty->name }}</option>
    @endforeach
</select>

<select name="department" class="filter-select" onchange="this.form.submit()">
    <option value="">All departments</option>
    @if ($filters['faculty'] > 0)
        @foreach ($listed as $department)
            <option value="{{ $department->id }}" @selected($filters['department'] === $department->id)>{{ $department->name }}</option>
        @endforeach
        @if ($stray)
            <option value="{{ $stray->id }}" selected>{{ $stray->name }} (not in this faculty)</option>
        @endif
    @else
        @foreach ($faculties as $faculty)
            <optgroup label="{{ $faculty->name }}">
                @foreach ($departments->where('faculty_id', $faculty->id) as $department)
                    <option value="{{ $department->id }}" @selected($filters['department'] === $department->id)>{{ $department->name }}</option>
                @endforeach
            </optgroup>
        @endforeach
    @endif
</select>

<select name="year" class="filter-select" onchange="this.form.submit()">
    <option value="">All years</option>
    @foreach (config('school.years') as $y)
        <option value="{{ $y }}" @selected($filters['year'] === (string) $y)>Year {{ $y }}</option>
    @endforeach
</select>

<select name="class" class="filter-select" onchange="this.form.submit()">
    <option value="">All classes</option>
    @foreach ($classes as $class)
        <option value="{{ $class }}" @selected($filters['class'] === $class)>{{ $class }}</option>
    @endforeach
</select>
