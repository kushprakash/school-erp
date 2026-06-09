<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old homeworks table if exists to recreate it properly
        Schema::dropIfExists('homeworks');

        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('sections')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('homework_date');
            $table->date('submission_date');
            $table->decimal('marks', 8, 2)->default(0.00);
            $table->string('status')->default('published'); // published, draft
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->constrained('homeworks')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->dateTime('submission_date');
            $table->text('description')->nullable();
            $table->string('status')->default('submitted'); // submitted, reviewed, late
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('homework_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_id')->nullable()->constrained('homeworks')->onDelete('cascade');
            $table->foreignId('homework_submission_id')->nullable()->constrained('homework_submissions')->onDelete('cascade');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type')->nullable(); // pdf, image, video, doc, etc.
            $table->timestamps();
        });

        Schema::create('homework_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('homework_submission_id')->constrained('homework_submissions')->onDelete('cascade');
            $table->decimal('marks_obtained', 8, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable(); // maps to users
            $table->dateTime('review_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homework_reviews');
        Schema::dropIfExists('homework_attachments');
        Schema::dropIfExists('homework_submissions');
        Schema::dropIfExists('homeworks');
    }
};
