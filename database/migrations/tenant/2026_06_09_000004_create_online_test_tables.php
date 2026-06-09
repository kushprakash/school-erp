<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_bank', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->string('question_type'); // mcq, subjective
            $table->text('question_text');
            $table->text('option_a')->nullable();
            $table->text('option_b')->nullable();
            $table->text('option_c')->nullable();
            $table->text('option_d')->nullable();
            $table->string('correct_option')->nullable(); // A, B, C, D
            $table->decimal('marks', 5, 2)->default(1.00);
            $table->string('difficulty')->default('medium'); // easy, medium, hard
            $table->text('explanation')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('online_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained('sections')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('test_type'); // series, mock, exam
            $table->integer('duration_minutes')->default(30);
            $table->decimal('total_marks', 5, 2)->default(0.00);
            $table->decimal('passing_marks', 5, 2)->default(0.00);
            $table->boolean('has_negative_marking')->default(false);
            $table->decimal('negative_mark', 4, 2)->default(0.00);
            $table->dateTime('start_datetime')->nullable();
            $table->dateTime('end_datetime')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('test_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('online_tests')->onDelete('cascade');
            $table->foreignId('question_id')->constrained('question_bank')->onDelete('cascade');
            $table->decimal('marks', 5, 2)->nullable(); // Overrides default question marks if specified
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('student_test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('online_tests')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->dateTime('started_at');
            $table->dateTime('submitted_at')->nullable();
            $table->json('answers')->nullable(); // JSON object of question_id => submitted_answer
            $table->decimal('obtained_marks', 5, 2)->default(0.00);
            $table->decimal('total_marks', 5, 2)->default(0.00);
            $table->decimal('percentage', 5, 2)->default(0.00);
            $table->string('grade')->nullable();
            $table->integer('rank')->nullable();
            $table->boolean('is_evaluated')->default(false);
            $table->string('result_status')->default('pending'); // pass, fail, pending
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_test_attempts');
        Schema::dropIfExists('test_questions');
        Schema::dropIfExists('online_tests');
        Schema::dropIfExists('question_bank');
    }
};
