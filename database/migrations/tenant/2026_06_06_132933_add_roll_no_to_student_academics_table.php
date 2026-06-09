<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store roll_no per session in student_academics.
     * This allows each academic session to have independent roll number sequences
     * without overwriting historical session data on the students table.
     */
    protected $connection = 'tenant';

    public function up(): void
    {
        if (!Schema::connection('tenant')->hasColumn('student_academics', 'roll_no')) {
            Schema::connection('tenant')->table('student_academics', function (Blueprint $table) {
                $table->unsignedInteger('roll_no')->nullable()->after('section_id')
                      ->comment('Session-specific roll number; keeps history across sessions');
            });
        }
    }

    public function down(): void
    {
        Schema::connection('tenant')->table('student_academics', function (Blueprint $table) {
            $table->dropColumn('roll_no');
        });
    }
};
