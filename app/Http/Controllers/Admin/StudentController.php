<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $shift = (string) $request->query('shift', '');
        $year = (string) $request->query('year', '');
        $facultyId = (int) $request->query('faculty', 0);

        if (! array_key_exists($shift, config('school.shifts'))) {
            $shift = '';
        }
        if (! in_array((int) $year, config('school.years'), true)) {
            $year = '';
        }

        $faculties = Faculty::orderBy('id')->get();

        if (! $faculties->contains('id', $facultyId)) {
            $facultyId = 0;
        }

        $students = Student::with(['user', 'faculty', 'department'])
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
            ->when($facultyId > 0, fn ($query) => $query->where('faculty_id', $facultyId))
            ->when($shift !== '', fn ($query) => $query->where('shift', $shift))
            ->when($year !== '', fn ($query) => $query->where('year', (int) $year))
            ->orderBy('student_code')
            ->get();

        return view('admin.students.index', compact('students', 'faculties', 'search', 'shift', 'year', 'facultyId'));
    }

    public function create()
    {
        return view('admin.students.form', $this->formData(new Student()));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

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
                'shift' => $data['shift'],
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

        $data = $request->validate($this->rules($request, $student));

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
                'shift' => $data['shift'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    private function rules(Request $request, ?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student?->user_id)],
            'student_code' => ['required', 'string', 'max:20', Rule::unique('students', 'student_code')->ignore($student?->id)],
            'faculty_id' => ['required', 'exists:faculties,id'],
            // The department must belong to the selected faculty.
            'department_id' => ['required', Rule::exists('departments', 'id')->where('faculty_id', $request->input('faculty_id'))],
            'year' => ['required', Rule::in(config('school.years'))],
            'class_name' => ['required', 'string', 'max:30'],
            'shift' => ['required', Rule::in(array_keys(config('school.shifts')))],
            'password' => $student
                ? ['nullable', 'string', 'min:8', 'max:100']
                : ['required', 'string', 'min:8', 'max:100'],
        ];
    }

    private function formData(Student $student): array
    {
        return [
            'student' => $student,
            'faculties' => Faculty::with(['departments' => fn ($query) => $query->orderBy('name')])->orderBy('id')->get(),
        ];
    }
}
