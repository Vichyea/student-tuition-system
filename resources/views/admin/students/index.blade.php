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
        <div class="toolbar">
            <form method="GET" action="{{ route('admin.students.index') }}" class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search name, ID, program">
            </form>
            <a href="{{ route('admin.students.create') }}" class="btn-dark-pill">
                <i class="bi bi-plus-lg"></i> Add student
            </a>
        </div>
    </div>

    <div class="records">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Program</th>
                    <th>Email</th>
                    <th style="width: 110px;">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>
                        <div class="cell-name">{{ $student->user->name }}</div>
                        <div class="cell-sub">{{ $student->student_code }}</div>
                    </td>
                    <td>{{ $student->program }}</td>
                    <td>{{ $student->user->email }}</td>
                    <td>
                        <a class="action-link" href="{{ route('admin.students.edit', $student) }}">
                            Edit <i class="bi bi-arrow-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">No students found.</td></tr>
            @endforelse
            </tbody>
        </table>
        <div class="records-footer">{{ $students->count() }} {{ $students->count() === 1 ? 'record' : 'records' }}</div>
    </div>
@endsection
