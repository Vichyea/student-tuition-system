<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use App\Support\StudentFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $filters = StudentFilters::from($request);

        $students = StudentFilters::query($filters)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('student_code', 'like', "%{$search}%")
                        ->orWhere('class_name', 'like', "%{$search}%")
                        ->orWhereHas('faculty', fn ($f) => $f->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('department', fn ($d) => $d->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->get();

        return view('admin.students.index', StudentFilters::options() + [
            'students' => $students,
            'search' => $search,
            'filters' => $filters,
            'shiftSummary' => StudentFilters::shiftSummary($students),
        ]);
    }

    public function create()
    {
        return view('admin.students.form', $this->formData(new Student()));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // One transaction: the login account and the student record are saved together or not at all.
        DB::transaction(function () use ($data) {
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->role = 'student';
            $user->save();

            Student::create([
                'user_id' => $user->id,
                'student_code' => $data['student_code'],
                'faculty_id' => $data['faculty_id'],
                'department_id' => $data['department_id'],
                'year' => (int) $data['year'],
                'class_name' => $data['class_name'],
                'shift' => Student::shiftFromClass($data['class_name']),
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student added.');
    }

    public function edit(Student $student)
    {
        $student->load('user');

        return view('admin.students.form', $this->formData($student));
    }

    public function update(Request $request, Student $student)
    {
        $student->load('user');

        $data = $this->validated($request, $student);

        DB::transaction(function () use ($data, $student) {
            $user = $student->user;
            $user->name = $data['name'];
            $user->email = $data['email'];

            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();

            $student->update([
                'student_code' => $data['student_code'],
                'faculty_id' => $data['faculty_id'],
                'department_id' => $data['department_id'],
                'year' => (int) $data['year'],
                'class_name' => $data['class_name'],
                'shift' => Student::shiftFromClass($data['class_name']),
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        // "m1" and " M1 " are accepted and saved as "M1".
        $request->merge(['class_name' => strtoupper(trim((string) $request->input('class_name', '')))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student?->user_id)],
            'student_code' => ['required', 'string', 'max:20', Rule::unique('students', 'student_code')->ignore($student?->id)],
            'faculty_id' => ['required', 'exists:faculties,id'],
            // The department must belong to the selected faculty.
            'department_id' => ['required', Rule::exists('departments', 'id')->where('faculty_id', $request->input('faculty_id'))],
            'year' => ['required', Rule::in(config('school.years'))],
            'class_name' => ['required', 'regex:/^[MAN][0-9]{1,2}$/'],
            'password' => $student
                ? ['nullable', 'string', 'min:8', 'max:100']
                : ['required', 'string', 'min:8', 'max:100'],
        ], [
            'class_name.regex' => 'Class must be M, A or N followed by a number, for example M1, A2 or N3.',
        ]);
    }

    private function formData(Student $student): array
    {
        return [
            'student' => $student,
            'faculties' => Faculty::with(['departments' => fn ($query) => $query->orderBy('name')])->orderBy('id')->get(),
            'classes' => StudentFilters::options()['classes'],
        ];
    }
}
