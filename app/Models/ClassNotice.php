<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClassNotice extends TenantModel
{
    use SoftDeletes;

    protected $table = 'class_notices';

    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'section_id',
        'teacher_user_id',
        'teacher_name',
        'title',
        'description',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('class_notices')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `class_notices` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `session_id` bigint unsigned NULL,
                        `class_id` bigint unsigned NOT NULL,
                        `section_id` bigint unsigned NULL,
                        `teacher_user_id` bigint unsigned NULL,
                        `teacher_name` varchar(255) NULL,
                        `title` varchar(255) NOT NULL,
                        `description` text NOT NULL,
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        `deleted_at` timestamp NULL,
                        KEY `cn_class_idx` (`class_id`, `section_id`)
                    )"
                );
            }
        } catch (\Throwable) {
            // Non-blocking fallback
        }
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}

