<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Faculty of Science' => [
                'Mathematics', 'Physics', 'Chemistry', 'Biology', 'Environmental Science', 'Computer Science',
            ],
            'Faculty of Engineering' => [
                'Environmental Engineering',
                'Information Technology Engineering',
                'Telecommunication and Electronic Engineering',
                'Bio-Engineering',
                'Automation & Supply Chain Systems Engineering',
            ],
            'Faculty of Social Science and Humanities' => [
                'Tourism', 'Sociology', 'Social Work', 'Psychology', 'Philosophy', 'Linguistics',
                'Khmer Literature', 'International Business Management', 'History', 'Geography and Land Management',
            ],
            'Faculty of Development Studies' => [
                'Community Development', 'Economic Development', 'Natural Resource Management and Development',
            ],
            'Institute of Foreign Languages' => [
                'English', 'French', 'Japanese', 'Korean', 'Chinese', 'Thai',
            ],
        ];

        foreach ($data as $facultyName => $departments) {
            $faculty = Faculty::firstOrCreate(['name' => $facultyName]);

            foreach ($departments as $departmentName) {
                Department::firstOrCreate(['faculty_id' => $faculty->id, 'name' => $departmentName]);
            }
        }
    }
}
