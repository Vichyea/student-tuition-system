{{-- Needs: $filters, $faculties, $classes. Place inside a GET form. --}}
<select name="faculty" class="filter-select" onchange="this.form.submit()">
    <option value="">All faculties</option>
    @foreach ($faculties as $faculty)
        <option value="{{ $faculty->id }}" @selected($filters['faculty'] === $faculty->id)>{{ $faculty->name }}</option>
    @endforeach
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

<select name="shift" class="filter-select" onchange="this.form.submit()">
    <option value="">All shifts</option>
    @foreach (config('school.shifts') as $code => $label)
        <option value="{{ $code }}" @selected($filters['shift'] === $code)>{{ $label }}</option>
    @endforeach
</select>
