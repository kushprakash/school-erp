<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Update exams table to match common database columns
        if (Schema::hasTable('exams')) {
            Schema::table('exams', function (Blueprint $table) {
                if (!Schema::hasColumn('exams', 'session_id')) {
                    $table->unsignedBigInteger('session_id')->nullable()->after('branch_id');
                }
                if (!Schema::hasColumn('exams', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable()->after('status');
                }
                if (!Schema::hasColumn('exams', 'updated_by')) {
                    $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
                }
            });
        }

        // 2. Create exam_subjects table
        Schema::create('exam_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->decimal('max_marks', 5, 2)->default(100.00);
            $table->decimal('passing_marks', 5, 2)->default(33.00);
            $table->date('exam_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 3. Create exam_marks table
        Schema::create('exam_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreignId('exam_id')->constrained('exams')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->decimal('marks_obtained', 5, 2)->default(0.00);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 4. Create grades table
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('grade_name');
            $table->decimal('min_mark', 5, 2);
            $table->decimal('max_mark', 5, 2);
            $table->decimal('grade_point', 3, 1)->default(0.0);
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 5. Create results table
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            $table->unsignedBigInteger('exam_id')->nullable(); // nullable if aggregate term result
            $table->decimal('total_max_marks', 6, 2)->default(0.00);
            $table->decimal('total_obtained_marks', 6, 2)->default(0.00);
            $table->decimal('percentage', 5, 2)->default(0.00);
            $table->string('grade')->nullable();
            $table->string('result_status')->default('Pass'); // Pass, Fail, Compartment
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 6. Create report_cards table
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            $table->unsignedBigInteger('exam_id')->nullable();
            $table->string('report_card_no')->nullable();
            $table->date('issue_date');
            $table->boolean('is_published')->default(false);
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            $table->json('co_scholastic_grades')->nullable();
            $table->text('teacher_remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('results');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('exam_marks');
        Schema::dropIfExists('exam_subjects');

        if (Schema::hasTable('exams')) {
            Schema::table('exams', function (Blueprint $table) {
                if (Schema::hasColumn('exams', 'session_id')) {
                    $table->dropColumn('session_id');
                }
                if (Schema::hasColumn('exams', 'created_by')) {
                    $table->dropColumn('created_by');
                }
                if (Schema::hasColumn('exams', 'updated_by')) {
                    $table->dropColumn('updated_by');
                }
            });
        }
    }
};
