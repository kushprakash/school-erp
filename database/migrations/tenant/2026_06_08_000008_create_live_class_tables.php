<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained('sections')->onDelete('set null');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('live_type'); // zoom, youtube_live, google_meet
            $table->dateTime('start_time');
            $table->integer('duration'); // in minutes
            $table->string('meeting_id')->nullable(); // Zoom Meeting ID, Youtube stream ID, etc.
            $table->string('meeting_password')->nullable(); // Zoom Meeting password
            $table->text('join_url')->nullable(); // join url
            $table->string('status')->default('pending'); // pending, active, completed, cancelled
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('live_class_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_class_id')->constrained('live_classes')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('live_class_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('live_class_id')->constrained('live_classes')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->dateTime('joined_at');
            $table->dateTime('left_at')->nullable();
            $table->integer('duration')->default(0); // in seconds
            $table->timestamps();
        });

        Schema::create('live_recordings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->foreignId('live_class_id')->constrained('live_classes')->onDelete('cascade');
            $table->string('title');
            $table->string('video_source')->default('bunny_stream'); // bunny_stream, youtube, vimeo, upload
            $table->string('video_id')->nullable();
            $table->text('video_url')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_recordings');
        Schema::dropIfExists('live_class_attendance');
        Schema::dropIfExists('live_class_students');
        Schema::dropIfExists('live_classes');
    }
};
