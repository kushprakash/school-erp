<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('tenant')->hasTable('transport_routes') && !Schema::connection('tenant')->hasColumn('transport_routes', 'distance')) {
            Schema::connection('tenant')->table('transport_routes', function (Blueprint $table) {
                $table->decimal('distance', 8, 2)->nullable()->after('end_place');
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('tenant')->hasTable('transport_routes') && Schema::connection('tenant')->hasColumn('transport_routes', 'distance')) {
            Schema::connection('tenant')->table('transport_routes', function (Blueprint $table) {
                $table->dropColumn('distance');
            });
        }
    }
};

