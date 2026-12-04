<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SchoolHoliday extends TenantModel
{
    use SoftDeletes;

    protected $table = 'school_holidays';

    protected $fillable = [
        'branch_id',
        'session_id',
        'title',
        'holiday_type',
        'start_date',
        'end_date',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('school_holidays')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `school_holidays` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `session_id` bigint unsigned NULL,
                        `title` varchar(255) NOT NULL,
                        `holiday_type` varchar(100) NOT NULL DEFAULT 'Festival',
                        `start_date` date NOT NULL,
                        `end_date` date NOT NULL,
                        `description` text NULL,
                        `is_active` tinyint(1) NOT NULL DEFAULT 1,
                        `created_by` bigint unsigned NULL,
                        `updated_by` bigint unsigned NULL,
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        `deleted_at` timestamp NULL,
                        KEY `school_holidays_branch_idx` (`branch_id`),
                        KEY `school_holidays_start_idx` (`start_date`)
                    )"
                );
            }
        } catch (\Throwable) {
            // Non-blocking fallback
        }
    }
}

