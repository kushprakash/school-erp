<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_collection_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('fee_collection_id');
            $table->unsignedBigInteger('fee_type_id');
            $table->unsignedTinyInteger('month')->comment('1-12');
            $table->unsignedSmallInteger('year');
            $table->decimal('amount', 10, 2);
            $table->timestamps();

            $table->foreign('fee_collection_id')->references('id')->on('fee_collections')->onDelete('cascade');
            $table->foreign('fee_type_id')->references('id')->on('fee_types')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_collection_details');
    }
};
