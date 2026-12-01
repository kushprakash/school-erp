<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('student_documents') && !Schema::connection('tenant')->hasColumn('student_documents', 'document_number')) {
            Schema::connection('tenant')->table('student_documents', function (Blueprint $table) {
                $table->string('document_number')->nullable()->after('document_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('student_documents') && Schema::connection('tenant')->hasColumn('student_documents', 'document_number')) {
            Schema::connection('tenant')->table('student_documents', function (Blueprint $table) {
                $table->dropColumn('document_number');
            });
        }
    }
};

