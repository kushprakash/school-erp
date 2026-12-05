<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MobileDeviceToken extends TenantModel
{
    protected $table = 'mobile_device_tokens';

    protected $fillable = [
        'branch_id',
        'user_role',
        'user_ref_id',
        'device_token',
        'platform',
        'device_name',
        'is_active',
        'last_used_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('mobile_device_tokens')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `mobile_device_tokens` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `user_role` varchar(30) NOT NULL,
                        `user_ref_id` bigint unsigned NOT NULL,
                        `device_token` varchar(512) NOT NULL,
                        `platform` varchar(20) NOT NULL DEFAULT 'android',
                        `device_name` varchar(150) NULL,
                        `is_active` tinyint(1) NOT NULL DEFAULT 1,
                        `last_used_at` timestamp NULL,
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        KEY `mdt_role_ref_idx` (`user_role`, `user_ref_id`),
                        KEY `mdt_token_idx` (`device_token`(191))
                    )"
                );
            }
        } catch (\Throwable) {
            // Non-blocking fallback
        }
    }
}

