<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentImportController extends Controller
{
    private const COLUMNS = ['name', 'email', 'student_id', 'faculty', 'department', 'year', 'class', 'password'];

    private const REQUIRED = ['name', 'email', 'student_id', 'faculty', 'department', 'year', 'class'];

    private const ALIASES = [
        'full_name' => 'name',
        'e_mail' => 'email',
        'studentid' => 'student_id',
        'student_code' => 'student_id',
        'id' => 'student_id',
        'class_name' => 'class',
        'faculty_name' => 'faculty',
        'department_name' => 'department',
    ];

    private const MAX_ROWS = 500;

    public function create()
    {
        return view('admin.students.import', [
            'faculties' => Faculty::with(['departments' => fn ($q) => $q->orderBy('name')])->orderBy('id')->get(),
        ]);
    }

    public function template()
    {
        $rows = [
            self::COLUMNS,
            ['Sok Dara', 'dara@example.com', 'STU-25001', 'Faculty of Science', 'Computer Science', 1, 'M1', ''],
            ['Chan Sopheak', 'sopheak@example.com', 'STU-25002', 'Faculty of Engineering', 'Information Technology Engineering', 1, 'A1', ''],
        ];

        // The BOM at the start makes Excel open Khmer text correctly.
        $csv = "\xEF\xBB\xBF";
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(fn ($cell) => '"' . str_replace('"', '""', (string) $cell) . '"', $row)) . "\r\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="students-template.csv"',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:2048'],
        ], [
            'file.required' => 'Please choose a CSV file.',
            'file.extensions' => 'The file must be a .csv file.',
            'file.max' => 'The file may not be larger than 2 MB.',
        ]);

        set_time_limit(300);

        [$rows, $problem] = $this->readCsv($request->file('file')->getRealPath());

        if ($problem) {
            return back()->withErrors(['file' => $problem]);
        }

        $faculties = Faculty::all()->keyBy(fn ($f) => mb_strtolower($f->name));
        $departments = Department::all()->keyBy(fn ($d) => $d->faculty_id . '|' . mb_strtolower($d->name));
        $takenEmails = User::pluck('email')->map(fn ($e) => mb_strtolower($e))->flip()->all();
        $takenCodes = Student::pluck('student_code')->map(fn ($c) => mb_strtolower($c))->flip()->all();
        $shiftNames = ['morning' => 'M', 'afternoon' => 'A', 'night' => 'N'];

        $errors = [];
        $clean = [];
        $seenEmails = [];
        $seenCodes = [];

        foreach ($rows as $line => $row) {
            $problems = [];

            $name = trim($row['name'] ?? '');
            $email = mb_strtolower(trim($row['email'] ?? ''));
            $code = trim($row['student_id'] ?? '');
            $facultyName = trim($row['faculty'] ?? '');
            $departmentName = trim($row['department'] ?? '');
            $year = trim($row['year'] ?? '');
            $class = strtoupper(trim($row['class'] ?? ''));
            $shiftRaw = mb_strtolower(trim($row['shift'] ?? ''));
            $password = trim($row['password'] ?? '');

            if ($name === '' || mb_strlen($name) > 255) {
                $problems[] = 'Name is required (up to 255 characters).';
            }

            if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
                $problems[] = 'Email is missing or not valid.';
            } elseif (isset($takenEmails[$email])) {
                $problems[] = "Email {$email} already has an account.";
            } elseif (isset($seenEmails[$email])) {
                $problems[] = "Email {$email} appears twice in the file (first on line {$seenEmails[$email]}).";
            }

            $codeKey = mb_strtolower($code);
            if ($code === '' || mb_strlen($code) > 20) {
                $problems[] = 'Student ID is required (up to 20 characters).';
            } elseif (isset($takenCodes[$codeKey])) {
                $problems[] = "Student ID {$code} already exists.";
            } elseif (isset($seenCodes[$codeKey])) {
                $problems[] = "Student ID {$code} appears twice in the file (first on line {$seenCodes[$codeKey]}).";
            }

            $faculty = $faculties[mb_strtolower($facultyName)] ?? null;
            $department = null;

            if (! $faculty) {
                $problems[] = "Faculty \"{$facultyName}\" was not found. Use the exact names listed on this page.";
            } else {
                $department = $departments[$faculty->id . '|' . mb_strtolower($departmentName)] ?? null;

                if (! $department) {
                    $problems[] = "Department \"{$departmentName}\" does not belong to {$faculty->name}.";
                }
            }

            if (! ctype_digit($year) || ! in_array((int) $year, config('school.years'), true)) {
                $problems[] = 'Year must be one of: ' . implode(', ', config('school.years')) . '.';
            }

            // The class is a shift letter plus a number (M1, A2, N3). The shift is its first letter.
            $shift = null;

            if (! preg_match('/^[MAN][0-9]{1,2}$/', $class)) {
                $problems[] = 'Class must be M, A or N followed by a number, for example M1, A2 or N3.';
            } else {
                $shift = substr($class, 0, 1);

                // An optional "shift" column is accepted, but it must agree with the class.
                if ($shiftRaw !== '') {
                    $given = array_key_exists(strtoupper($shiftRaw), config('school.shifts'))
                        ? strtoupper($shiftRaw)
                        : ($shiftNames[$shiftRaw] ?? null);

                    if ($given !== $shift) {
                        $problems[] = "Shift \"{$row['shift']}\" does not match class {$class}. Class {$class} is a " . config('school.shifts.' . $shift) . ' class.';
                    }
                }
            }

            if ($password !== '' && mb_strlen($password) < 8) {
                $problems[] = 'Password must be at least 8 characters, or leave it empty to generate one.';
            }

            if ($email !== '') {
                $seenEmails[$email] ??= $line;
            }
            if ($code !== '') {
                $seenCodes[$codeKey] ??= $line;
            }

            if ($problems) {
                $errors[] = ['line' => $line, 'messages' => $problems];

                continue;
            }

            $clean[] = [
                'name' => $name,
                'email' => $email,
                'code' => $code,
                'faculty_id' => $faculty->id,
                'department_id' => $department->id,
                'year' => (int) $year,
                'class' => $class,
                'shift' => $shift,
                'password' => $password,
            ];
        }

        if ($errors) {
            return redirect()->route('admin.students.import')
                ->with('import_errors', $errors)
                ->with('import_total', count($rows));
        }

        $credentials = [];

        DB::transaction(function () use ($clean, &$credentials) {
            foreach ($clean as $row) {
                $plain = $row['password'] !== '' ? $row['password'] : $this->temporaryPassword();

                $user = new User();
                $user->name = $row['name'];
                $user->email = $row['email'];
                $user->password = Hash::make($plain);
                $user->role = 'student';
                $user->save();

                Student::create([
                    'user_id' => $user->id,
                    'student_code' => $row['code'],
                    'faculty_id' => $row['faculty_id'],
                    'department_id' => $row['department_id'],
                    'year' => $row['year'],
                    'class_name' => $row['class'],
                    'shift' => $row['shift'],
                ]);

                $credentials[] = [
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'student_id' => $row['code'],
                    'password' => $plain,
                ];
            }
        });

        return redirect()->route('admin.students.import')->with('imported', $credentials);
    }

    // Returns [rows keyed by their line number in the file, error message or null].
    private function readCsv(string $path): array
    {
        $content = file_get_contents($path);

        if ($content === false || trim($content) === '') {
            return [[], 'The file is empty.'];
        }

        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
        }

        // Drop blank lines before the header, but remember how many, so line numbers match the real file.
        $trimmed = ltrim($content, "\r\n\t ");
        $skipped = substr_count(substr($content, 0, strlen($content) - strlen($trimmed)), "\n");
        $content = $trimmed;

        // Excel in some regions saves CSV with ";" instead of ",".
        $firstLine = (string) strtok($content, "\r\n");
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $header = fgetcsv($stream, 0, $delimiter, '"', '');

        if (! $header) {
            fclose($stream);

            return [[], 'The header row is missing.'];
        }

        $header = array_map(function ($column) {
            $column = mb_strtolower(trim((string) $column));
            $column = preg_replace('/[\s\-]+/', '_', $column);

            return self::ALIASES[$column] ?? $column;
        }, $header);

        $missing = array_diff(self::REQUIRED, $header);

        if ($missing) {
            fclose($stream);

            return [[], 'Missing column(s): ' . implode(', ', $missing)
                . '. The columns found in your file were: ' . (implode(', ', array_filter($header)) ?: 'none')
                . '. Download the template to see the exact column names.'];
        }

        $rows = [];
        $line = $skipped + 1;

        while (($cells = fgetcsv($stream, 0, $delimiter, '"', '')) !== false) {
            $line++;

            if (count(array_filter($cells, fn ($cell) => trim((string) $cell) !== '')) === 0) {
                continue; // skip blank lines
            }

            $row = [];
            foreach ($header as $index => $column) {
                $row[$column] = $cells[$index] ?? '';
            }

            $rows[$line] = $row;

            if (count($rows) > self::MAX_ROWS) {
                fclose($stream);

                return [[], 'The file has more than ' . self::MAX_ROWS . ' students. Please split it into smaller files.'];
            }
        }

        fclose($stream);

        if (! $rows) {
            return [[], 'The file has no student rows.'];
        }

        return [$rows, null];
    }

    private function temporaryPassword(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
        $password = '';

        for ($i = 0; $i < 10; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $password;
    }
}
