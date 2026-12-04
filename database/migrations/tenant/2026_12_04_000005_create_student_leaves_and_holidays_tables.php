<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('student_leaves')) {
            Schema::create('student_leaves', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->default(1)->index();
                $table->unsignedBigInteger('session_id')->nullable()->index();
                $table->unsignedBigInteger('student_id')->index();
                $table->string('applied_by_role', 20)->default('student');
                $table->string('applied_by_name')->nullable();
                $table->string('leave_type', 100)->default('Sick Leave');
                $table->date('start_date');
                $table->date('end_date');
                $table->integer('total_days')->default(1);
                $table->text('reason');
                $table->string('attachment_path')->nullable();
                $table->string('status', 30)->default('pending');
                $table->text('admin_remarks')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('school_holidays')) {
            Schema::create('school_holidays', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->default(1)->index();
                $table->unsignedBigInteger('session_id')->nullable()->index();
                $table->string('title');
                $table->string('holiday_type', 100)->default('Festival');
                $table->date('start_date')->index();
                $table->date('end_date');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_holidays');
        Schema::dropIfExists('student_leaves');
    }
};

