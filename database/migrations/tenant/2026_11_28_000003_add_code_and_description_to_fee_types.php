<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('fee_types')) {
            Schema::connection('tenant')->table('fee_types', function (Blueprint $table) {
                if (!Schema::connection('tenant')->hasColumn('fee_types', 'code')) {
                    $table->string('code', 50)->nullable()->after('name');
                }
                if (!Schema::connection('tenant')->hasColumn('fee_types', 'description')) {
                    $table->text('description')->nullable()->after('code');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('fee_types')) {
            Schema::connection('tenant')->table('fee_types', function (Blueprint $table) {
                if (Schema::connection('tenant')->hasColumn('fee_types', 'description')) {
                    $table->dropColumn('description');
                }
                if (Schema::connection('tenant')->hasColumn('fee_types', 'code')) {
                    $table->dropColumn('code');
                }
            });
        }
    }
};

