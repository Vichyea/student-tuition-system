@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', $student->exists ? 'Edit Student' : 'Add Student')
@section('subtitle', $student->exists
    ? 'Update the student information. Leave the password empty to keep it unchanged.'
    : 'Create the student record and the login account in one step.')

@section('content')
    <form method="POST"
          action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}"
          class="form-card" novalidate>
        @csrf
        @if ($student->exists) @method('PUT') @endif

        <div class="form-grid">
            <div class="form-field">
                <label for="name">Full name</label>
                <input id="name" name="name" type="text" class="form-input @error('name') is-invalid @enderror"
                       value="{{ old('name', $student->user?->name) }}" required>
                @error('name') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="student_code">Student ID</label>
                <input id="student_code" name="student_code" type="text" placeholder="STU-24006"
                       class="form-input @error('student_code') is-invalid @enderror"
                       value="{{ old('student_code', $student->student_code) }}" required>
                @error('student_code') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="email">Email (used to log in)</label>
                <input id="email" name="email" type="email" class="form-input @error('email') is-invalid @enderror"
                       value="{{ old('email', $student->user?->email) }}" required>
                @error('email') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="program">Program</label>
                <input id="program" name="program" type="text" list="program-list"
                       class="form-input @error('program') is-invalid @enderror"
                       value="{{ old('program', $student->program) }}" required>
                <datalist id="program-list">
                    @foreach ($programs as $program)
                        <option value="{{ $program }}">
                    @endforeach
                </datalist>
                @error('program') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field form-span-2">
                <label for="password">{{ $student->exists ? 'New password (optional)' : 'Temporary password' }}</label>
                <div class="input-with-button">
                    <input id="password" name="password" type="text" autocomplete="off"
                           class="form-input @error('password') is-invalid @enderror"
                           placeholder="At least 8 characters" {{ $student->exists ? '' : 'required' }}>
                    <button type="button" class="btn-light-pill" id="generatePassword">Generate</button>
                </div>
                <div class="field-hint">
                    {{ $student->exists ? 'Fill this in only to reset the student\'s password.' : 'Give this password to the student. They use it with their email to sign in.' }}
                </div>
                @error('password') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-dark-pill">{{ $student->exists ? 'Save changes' : 'Add student' }}</button>
            <a href="{{ route('admin.students.index') }}" class="btn-light-pill">Cancel</a>
        </div>
    </form>

    <script>
    (function () {
        var button = document.getElementById('generatePassword');
        var field = document.getElementById('password');

        button.addEventListener('click', function () {
            var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
            var numbers = new Uint32Array(10);
            crypto.getRandomValues(numbers);

            var result = '';
            numbers.forEach(function (n) { result += chars[n % chars.length]; });
            field.value = result;
        });
    })();
    </script>
@endsection
