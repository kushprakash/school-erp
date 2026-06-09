<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('question_categories')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_private')->default(false);
            $table->string('voice_path')->nullable();
            $table->string('status')->default('pending'); // pending, active, solved
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('question_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->nullable(); // Set if staff/teacher replies (referencing tenant users table)
            $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('cascade'); // Set if student replies
            $table->text('reply_text')->nullable();
            $table->string('voice_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('question_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->nullable()->constrained('questions')->onDelete('cascade');
            $table->foreignId('question_reply_id')->nullable()->constrained('question_replies')->onDelete('cascade');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type'); // image, pdf, other
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_attachments');
        Schema::dropIfExists('question_replies');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('question_categories');
    }
};
