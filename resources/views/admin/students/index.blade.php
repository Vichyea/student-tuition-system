@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Student Management')
@section('subtitle', 'Add students, update their information, and manage their login accounts.')

@section('content')
    @if (session('success'))
        <div class="flash flash--success">{{ session('success') }}</div>
    @endif

    <div class="section-heading">
        <h2>All students</h2>

        <form method="GET" action="{{ route('admin.students.index') }}" class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search name, ID, class">
            </div>

            <select name="faculty" class="filter-select" onchange="this.form.submit()">
                <option value="">All faculties</option>
                @foreach ($faculties as $faculty)
                    <option value="{{ $faculty->id }}" @selected($facultyId === $faculty->id)>{{ $faculty->name }}</option>
                @endforeach
            </select>

            <select name="shift" class="filter-select" onchange="this.form.submit()">
                <option value="">All shifts</option>
                @foreach (config('school.shifts') as $code => $label)
                    <option value="{{ $code }}" @selected($shift === $code)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="year" class="filter-select" onchange="this.form.submit()">
                <option value="">All years</option>
                @foreach (config('school.years') as $y)
                    <option value="{{ $y }}" @selected($year === (string) $y)>Year {{ $y }}</option>
                @endforeach
            </select>

            <a href="{{ route('admin.students.import') }}" class="btn-light-pill">
                <i class="bi bi-upload"></i> Import CSV
            </a>
            <a href="{{ route('admin.students.create') }}" class="btn-dark-pill">
                <i class="bi bi-plus-lg"></i> Add student
            </a>
        </form>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Faculty / Department</th>
                    <th>Year</th>
                    <th>Class</th>
                    <th>Shift</th>
                    <th style="width: 90px;">Action</th>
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
                    <td>Year {{ $student->year }}</td>
                    <td>{{ $student->class_name }}</td>
                    <td>{{ $student->shift }} · {{ $student->shift_label }}</td>
                    <td>
                        <a class="action-link" href="{{ route('admin.students.edit', $student) }}">
                            Edit <i class="bi bi-arrow-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No students found.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'record' : 'records' }}</div>
    </div>
@endsection
