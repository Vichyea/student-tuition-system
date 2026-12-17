<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
            $table->unique(['faculty_id', 'name']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('faculty_id')->nullable()->after('student_code')->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('faculty_id')->constrained()->nullOnDelete();
        });

        // The old free-text columns are replaced by faculty_id and department_id.
        $old = array_values(array_filter(['department', 'program'], fn ($column) => Schema::hasColumn('students', $column)));

        if ($old) {
            Schema::table('students', function (Blueprint $table) use ($old) {
                $table->dropColumn($old);
            });
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropConstrainedForeignId('faculty_id');
            $table->string('program')->default('');
            $table->string('department')->nullable();
        });

        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
    }
};
