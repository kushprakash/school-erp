<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fee_structures')) {
            Schema::table('fee_structures', function (Blueprint $table) {
                if (!Schema::hasColumn('fee_structures', 'applicable_months')) {
                    $table->json('applicable_months')->nullable()->after('total_amount');
                }
                if (!Schema::hasColumn('fee_structures', 'is_default')) {
                    $table->boolean('is_default')->default(false)->after('applicable_months');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('fee_structures')) {
            Schema::table('fee_structures', function (Blueprint $table) {
                if (Schema::hasColumn('fee_structures', 'is_default')) {
                    $table->dropColumn('is_default');
                }
                if (Schema::hasColumn('fee_structures', 'applicable_months')) {
                    $table->dropColumn('applicable_months');
                }
            });
        }
    }
};
