<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            if (!Schema::hasColumn('schools', 'partner_id')) {
                $table->foreignId('partner_id')->nullable()->after('plan_id')->constrained('partners')->nullOnDelete();
            }
            if (!Schema::hasColumn('schools', 'referral_code_used')) {
                $table->string('referral_code_used')->nullable()->after('partner_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            if (Schema::hasColumn('schools', 'partner_id')) {
                $table->dropConstrainedForeignId('partner_id');
            }
            if (Schema::hasColumn('schools', 'referral_code_used')) {
                $table->dropColumn('referral_code_used');
            }
        });
    }
};

