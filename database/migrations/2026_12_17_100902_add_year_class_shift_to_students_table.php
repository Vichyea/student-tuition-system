<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('students', 'year')) {
            Schema::table('students', function (Blueprint $table) {
                $table->unsignedTinyInteger('year')->default(1)->after('department_id');
            });
        }

        if (! Schema::hasColumn('students', 'class_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('class_name', 30)->nullable()->after('year');
            });
        }

        if (! Schema::hasColumn('students', 'shift')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('shift', 1)->default('M')->after('class_name');
            });
        }
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['year', 'class_name', 'shift']);
        });
    }
};
