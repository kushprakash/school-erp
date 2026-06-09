<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('followups', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('visitors', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('call_logs', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('complaints', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('postal_receives', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('postal_dispatches', function (Blueprint $table) { $table->softDeletes(); });
        Schema::table('gate_passes', function (Blueprint $table) { $table->softDeletes(); });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('followups', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('visitors', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('call_logs', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('complaints', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('postal_receives', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('postal_dispatches', function (Blueprint $table) { $table->dropSoftDeletes(); });
        Schema::table('gate_passes', function (Blueprint $table) { $table->dropSoftDeletes(); });
    }
};
