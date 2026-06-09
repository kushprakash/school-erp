<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Enquiries
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('enquiry_date');
            $table->date('next_follow_up_date')->nullable();
            $table->string('source')->nullable();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('status')->default('active'); // active, converted, dead
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 2. Follow Ups
        Schema::create('followups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->unsignedBigInteger('enquiry_id');
            $table->date('follow_up_date');
            $table->date('next_follow_up_date')->nullable();
            $table->text('response');
            $table->string('status')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 3. Visitors
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->string('id_card')->nullable();
            $table->string('purpose');
            $table->string('to_meet')->nullable();
            $table->date('date');
            $table->time('in_time');
            $table->time('out_time')->nullable();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 4. Call Logs
        Schema::create('call_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('name');
            $table->string('phone');
            $table->date('date');
            $table->date('follow_up_date')->nullable();
            $table->string('duration')->nullable();
            $table->text('note')->nullable();
            $table->string('call_type'); // incoming, outgoing
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 5. Complaints
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('complaint_by');
            $table->string('complaint_type');
            $table->string('phone')->nullable();
            $table->date('date');
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->string('assigned_to')->nullable();
            $table->string('status')->default('open'); // open, in-progress, resolved
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 6. Postal Receives
        Schema::create('postal_receives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('from_title');
            $table->string('reference_no')->nullable();
            $table->text('address')->nullable();
            $table->string('to_title');
            $table->date('date');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 7. Postal Dispatches
        Schema::create('postal_dispatches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('to_title');
            $table->string('reference_no')->nullable();
            $table->text('address')->nullable();
            $table->string('from_title');
            $table->date('date');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // 8. Gate Passes
        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->string('type'); // student, staff, parent, other
            $table->unsignedBigInteger('user_type_id')->nullable();
            $table->string('name');
            $table->text('reason');
            $table->date('date');
            $table->time('out_time');
            $table->time('actual_in_time')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
        Schema::dropIfExists('postal_dispatches');
        Schema::dropIfExists('postal_receives');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('call_logs');
        Schema::dropIfExists('visitors');
        Schema::dropIfExists('followups');
        Schema::dropIfExists('enquiries');
    }
};
