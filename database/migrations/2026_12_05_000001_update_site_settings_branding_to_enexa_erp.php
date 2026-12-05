<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            return;
        }

        $replacements = [
            'site_name' => 'Enexa ERP',
            'meta_title' => 'Enexa ERP — Complete School Management, Fee Billing & Online Exam Software',
            'company_name' => 'Enexa IT Solutions Private Limited',
            'upi_merchant_name' => 'Enexa ERP',
            'copyright_text' => '© 2026 Enexa ERP. All rights reserved.',
        ];

        foreach ($replacements as $key => $newValue) {
            DB::table('site_settings')
                ->where('key', $key)
                ->where('value', 'like', '%SchoolWala%')
                ->update(['value' => $newValue, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Branding migration is intentionally non-destructive on rollback.
    }
};

