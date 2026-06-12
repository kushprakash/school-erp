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
        Schema::dropIfExists('student_fee_dues');
        Schema::dropIfExists('fee_collections');
        Schema::dropIfExists('fee_heads');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration as we don't want to restore deprecated tables
    }
};
