<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('fee_collection_id');
            $table->decimal('refund_amount', 10, 2);
            $table->text('refund_reason')->nullable();
            $table->date('refund_date');
            $table->unsignedBigInteger('refunded_by')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->foreign('fee_collection_id')->references('id')->on('fee_collections')->onDelete('cascade');
            $table->foreign('refunded_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_refunds');
    }
};
