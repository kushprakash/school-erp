<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('student_id');
            $table->enum('type', ['scholarship', 'student_discount', 'sibling_discount']);
            $table->enum('mode', ['fixed', 'percentage']);
            $table->decimal('amount', 10, 2);
            $table->unsignedTinyInteger('applicable_month')->nullable()->comment('Null means all months');
            $table->unsignedSmallInteger('applicable_year')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_discounts');
    }
};
