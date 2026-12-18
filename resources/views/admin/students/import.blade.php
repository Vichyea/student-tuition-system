@extends('layouts.portal')

@section('portal', 'admin')
@section('page_title', 'Import Students')
@section('subtitle', 'Add many students at once from a CSV file instead of typing them one by one.')

@section('content')
@php
    $imported = session('imported');
    $importErrors = session('import_errors');
    $total = session('import_total');
@endphp

    @if ($imported)
        <div class="flash flash--success">
            {{ count($imported) }} {{ count($imported) === 1 ? 'student was' : 'students were' }} imported.
        </div>

        <div class="section-heading">
            <h2>Login details for the new students</h2>
            <button type="button" class="btn-dark-pill" id="downloadCredentials"><i class="bi bi-download"></i> Download CSV</button>
        </div>
        <div class="rule-note">Save these now. The temporary passwords are shown only this once. Give each student their email and password.</div>

        <div class="records block">
            <table>
                <thead>
                    <tr><th>Student</th><th>Email</th><th>Temporary password</th></tr>
                </thead>
                <tbody>
                @foreach ($imported as $item)
                    <tr>
                        <td>
                            <div class="cell-name">{{ $item['name'] }}</div>
                            <div class="cell-sub">{{ $item['student_id'] }}</div>
                        </td>
                        <td>{{ $item['email'] }}</td>
                        <td class="mono">{{ $item['password'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="records-footer">
                <a class="action-link" href="{{ route('admin.students.index') }}">View all students <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <script>
        (function () {
            var credentials = @json($imported);

            document.getElementById('downloadCredentials').addEventListener('click', function () {
                var rows = [['Name', 'Email', 'Student ID', 'Temporary password']];
                credentials.forEach(function (c) { rows.push([c.name, c.email, c.student_id, c.password]); });

                var csv = rows.map(function (r) {
                    return r.map(function (cell) { return '"' + String(cell).replace(/"/g, '""') + '"'; }).join(',');
                }).join('\r\n');

                var blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
                var link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'new-student-logins.csv';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
        })();
        </script>
    @endif

    @if ($errors->has('file'))
        <div class="flash flash--error">{{ $errors->first('file') }}</div>
    @endif

    @if ($importErrors)
        <div class="flash flash--error">
            <strong>Nothing was imported.</strong>
            {{ count($importErrors) }} of {{ $total }} rows have problems. Fix them in your file and upload it again.
        </div>

        <div class="records block">
            <table>
                <thead>
                    <tr><th style="width: 90px;">Line</th><th>Problem</th></tr>
                </thead>
                <tbody>
                @foreach ($importErrors as $error)
                    <tr>
                        <td>Line {{ $error['line'] }}</td>
                        <td>
                            @foreach ($error['messages'] as $message)
                                <div>{{ $message }}</div>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="form-card form-card--wide import-help">
        <div class="section-heading" style="margin-top: 0;">
            <h2>1. Prepare the file</h2>
            <a href="{{ route('admin.students.import.template') }}" class="btn-light-pill"><i class="bi bi-download"></i> Download template</a>
        </div>

        <div class="records">
            <table>
                <thead>
                    <tr><th>Column</th><th>Required</th><th>Example</th><th>Notes</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>name</code></td><td>Yes</td><td>Sok Dara</td><td>Full name</td></tr>
                    <tr><td><code>email</code></td><td>Yes</td><td>dara@example.com</td><td>Used to log in. Must be unique</td></tr>
                    <tr><td><code>student_id</code></td><td>Yes</td><td>STU-25001</td><td>Must be unique</td></tr>
                    <tr><td><code>faculty</code></td><td>Yes</td><td>Faculty of Science</td><td>Exact name, see the list below</td></tr>
                    <tr><td><code>department</code></td><td>Yes</td><td>Computer Science</td><td>Must belong to that faculty</td></tr>
                    <tr><td><code>year</code></td><td>Yes</td><td>1</td><td>{{ implode(', ', config('school.years')) }}</td></tr>
                    <tr><td><code>class</code></td><td>Yes</td><td>CS-Y1-M</td><td>Class or group name</td></tr>
                    <tr><td><code>shift</code></td><td>Yes</td><td>M</td><td>M, A, N (or Morning, Afternoon, Night)</td></tr>
                    <tr><td><code>password</code></td><td>No</td><td></td><td>Leave empty to generate a temporary password</td></tr>
                </tbody>
            </table>
        </div>

        <div class="field-hint" style="margin-top: 10px;">
            In Excel, save with <strong>File → Save As → CSV UTF-8 (Comma delimited)</strong> so Khmer names keep their letters.
        </div>
    </div>

    <details class="form-card form-card--wide">
        <summary>Faculty and department names you can use</summary>
        @foreach ($faculties as $faculty)
            <div style="margin-bottom: 10px;">
                <div class="cell-name">{{ $faculty->name }}</div>
                <div class="cell-sub">{{ $faculty->departments->pluck('name')->join(', ') }}</div>
            </div>
        @endforeach
    </details>

    <form method="POST" action="{{ route('admin.students.import.store') }}" enctype="multipart/form-data" class="form-card form-card--wide">
        @csrf
        <div class="section-heading" style="margin-top: 0;">
            <h2>2. Upload the file</h2>
        </div>
        <input type="file" name="file" accept=".csv,text/csv" required class="form-input" style="height: auto; padding: 8px 12px;">
        <div class="field-hint">Up to 500 students and 2 MB per file. If any row has a problem, nothing is imported.</div>

        <div class="form-actions">
            <button type="submit" class="btn-dark-pill">Import students</button>
            <a href="{{ route('admin.students.index') }}" class="btn-light-pill">Back to students</a>
        </div>
    </form>
@endsection
