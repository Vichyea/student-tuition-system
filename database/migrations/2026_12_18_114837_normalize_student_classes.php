<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Old class names such as "CS-Y3-M" become "M1" (shift letter + number).
    // The shift is always the first letter of the class.
    public function up(): void
    {
        foreach (DB::table('students')->get(['id', 'class_name', 'shift']) as $row) {
            $class = strtoupper(trim((string) $row->class_name));

            if (! preg_match('/^[MAN][0-9]{1,2}$/', $class)) {
                $letter = in_array($row->shift, ['M', 'A', 'N'], true) ? $row->shift : 'M';
                $class = $letter . '1';
            }

            DB::table('students')->where('id', $row->id)->update([
                'class_name' => $class,
                'shift' => substr($class, 0, 1),
            ]);
        }
    }

    public function down(): void
    {
    }
};
