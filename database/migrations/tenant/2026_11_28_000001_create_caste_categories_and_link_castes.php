<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::connection('tenant')->hasTable('caste_categories')) {
            Schema::connection('tenant')->create('caste_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->index();
                $table->unsignedBigInteger('religion_id')->index();
                $table->string('name');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::connection('tenant')->hasTable('castes') && !Schema::connection('tenant')->hasColumn('castes', 'category_id')) {
            Schema::connection('tenant')->table('castes', function (Blueprint $table) {
                $table->unsignedBigInteger('category_id')->nullable()->after('religion_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('castes') && Schema::connection('tenant')->hasColumn('castes', 'category_id')) {
            Schema::connection('tenant')->table('castes', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });
        }
        Schema::connection('tenant')->dropIfExists('caste_categories');
    }
};

