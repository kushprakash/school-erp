<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * roll_no is now stored per-session in student_academics.roll_no.
     * Remove the legacy roll_no column from the students table.
     */
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->table('students', function (Blueprint $table) {
            $table->dropColumn('roll_no');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->table('students', function (Blueprint $table) {
            $table->string('roll_no')->nullable()->after('admission_no');
        });
    }
};
