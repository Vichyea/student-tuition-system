@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Student Management')
@section('subtitle', 'Add students, update their information, and manage their login accounts.')

@section('content')
    @include('partials.filter-error')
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

            @include('partials.filter-selects')

            <a href="{{ route('admin.students.import') }}" class="btn-light-pill">
                <i class="bi bi-upload"></i> Import CSV
            </a>
            <a href="{{ route('admin.students.create') }}" class="btn-dark-pill">
                <i class="bi bi-plus-lg"></i> Add student
            </a>
        </form>
    </div>

    @include('partials.shift-summary')

    <div class="records">
        <table>
            <thead>
                <tr>
                    @include('partials.student-heads')
                    <th style="width: 90px;">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    @include('partials.student-cells', ['student' => $student])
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
