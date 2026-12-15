<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        $students = Student::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('student_code', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->orderBy('student_code')
            ->get();

        return view('admin.students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('admin.students.form', [
            'student' => new Student(),
            'programs' => $this->programs(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'student_code' => ['required', 'string', 'max:20', 'unique:students,student_code'],
            'program' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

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
                'program' => $data['program'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student added.');
    }

    public function edit(Student $student)
    {
        $student->load('user');

        return view('admin.students.form', [
            'student' => $student,
            'programs' => $this->programs(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->load('user');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'student_code' => ['required', 'string', 'max:20', Rule::unique('students', 'student_code')->ignore($student->id)],
            'program' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
        ]);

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
                'program' => $data['program'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    private function programs()
    {
        return Student::query()->select('program')->distinct()->orderBy('program')->pluck('program');
    }
}
