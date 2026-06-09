<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('template_name');
            $table->string('type'); // sms, whatsapp, email, push
            $table->string('subject')->nullable();
            $table->text('content');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('message_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('receiver_type'); // student, parent, staff
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->string('type'); // sms, whatsapp, email
            $table->string('recipient');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status'); // sent, failed
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('receiver_type'); // student, parent, staff
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->string('title');
            $table->text('message');
            $table->string('status'); // sent, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
        Schema::dropIfExists('message_logs');
        Schema::dropIfExists('message_templates');
    }
};
