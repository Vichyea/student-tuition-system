@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', $student->exists ? 'Edit Student' : 'Add Student')
@section('subtitle', $student->exists
    ? 'Update the student information. Leave the password empty to keep it unchanged.'
    : 'Create the student record and the login account in one step.')

@section('content')
@php
    $departmentMap = $faculties->mapWithKeys(fn ($f) => [
        $f->id => $f->departments->map(fn ($d) => ['id' => $d->id, 'name' => $d->name])->values(),
    ]);
    $selectedFaculty = old('faculty_id', $student->faculty_id);
    $selectedDepartment = old('department_id', $student->department_id);
@endphp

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
                <label for="faculty_id">Faculty / Institute</label>
                <select id="faculty_id" name="faculty_id" class="form-input @error('faculty_id') is-invalid @enderror">
                    <option value="">Select faculty</option>
                    @foreach ($faculties as $faculty)
                        <option value="{{ $faculty->id }}" @selected((string) $selectedFaculty === (string) $faculty->id)>{{ $faculty->name }}</option>
                    @endforeach
                </select>
                @error('faculty_id') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id" class="form-input @error('department_id') is-invalid @enderror"></select>
                @error('department_id') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="year">Year of study</label>
                <select id="year" name="year" class="form-input @error('year') is-invalid @enderror">
                    @foreach (config('school.years') as $y)
                        <option value="{{ $y }}" @selected((string) old('year', $student->year ?? 1) === (string) $y)>Year {{ $y }}</option>
                    @endforeach
                </select>
                @error('year') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field">
                <label for="class_name">Class</label>
                <input id="class_name" name="class_name" type="text" list="class-list" placeholder="M1"
                       maxlength="3" autocomplete="off"
                       class="form-input @error('class_name') is-invalid @enderror"
                       value="{{ old('class_name', $student->class_name) }}" required>
                <datalist id="class-list">
                    @foreach ($classes as $class)
                        <option value="{{ $class }}">
                    @endforeach
                </datalist>
                <div class="field-hint" id="shiftHint"></div>
                @error('class_name') <div class="field-error-sm">{{ $message }}</div> @enderror
            </div>

            <div class="form-field form-span-2">
                <label for="email">Email (used to log in)</label>
                <input id="email" name="email" type="email" class="form-input @error('email') is-invalid @enderror"
                       value="{{ old('email', $student->user?->email) }}" required>
                @error('email') <div class="field-error-sm">{{ $message }}</div> @enderror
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
        // Faculty -> Department: the department list only shows departments of the chosen faculty.
        var map = @json($departmentMap);
        var selectedDepartment = @json($selectedDepartment);
        var facultySelect = document.getElementById('faculty_id');
        var departmentSelect = document.getElementById('department_id');

        function fillDepartments() {
            var list = map[facultySelect.value] || [];
            departmentSelect.innerHTML = '';

            var placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = list.length ? 'Select department' : 'Select a faculty first';
            departmentSelect.appendChild(placeholder);

            list.forEach(function (d) {
                var option = document.createElement('option');
                option.value = d.id;
                option.textContent = d.name;
                if (String(d.id) === String(selectedDepartment)) { option.selected = true; }
                departmentSelect.appendChild(option);
            });
        }

        facultySelect.addEventListener('change', function () {
            selectedDepartment = null;
            fillDepartments();
        });
        fillDepartments();

        // Class -> Shift: the first letter of the class is the shift.
        var shifts = @json(config('school.shifts'));
        var classInput = document.getElementById('class_name');
        var shiftHint = document.getElementById('shiftHint');

        function updateShift() {
            var value = classInput.value.trim().toUpperCase();
            var label = shifts[value.charAt(0)];
            shiftHint.textContent = label
                ? 'Shift: ' + label + ' (' + value.charAt(0) + ')'
                : 'M, A or N plus a number. M1 = Morning, A2 = Afternoon, N3 = Night.';
        }

        classInput.addEventListener('input', updateShift);
        updateShift();

        // Password generator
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
