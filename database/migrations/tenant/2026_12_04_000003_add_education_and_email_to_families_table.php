<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('families')) {
            Schema::table('families', function (Blueprint $table) {
                if (!Schema::hasColumn('families', 'father_education')) {
                    $table->string('father_education')->nullable()->after('father_occupation');
                }
                if (!Schema::hasColumn('families', 'mother_education')) {
                    $table->string('mother_education')->nullable()->after('mother_occupation');
                }
                if (!Schema::hasColumn('families', 'parent_email')) {
                    $table->string('parent_email')->nullable()->after('mother_education');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('families')) {
            Schema::table('families', function (Blueprint $table) {
                foreach (['father_education', 'mother_education', 'parent_email'] as $col) {
                    if (Schema::hasColumn('families', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
