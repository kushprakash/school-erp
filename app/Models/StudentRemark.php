<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentRemark extends TenantModel
{
    use SoftDeletes;

    protected $table = 'student_remarks';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'teacher_user_id',
        'teacher_name',
        'category',
        'remark',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('student_remarks')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `student_remarks` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `session_id` bigint unsigned NULL,
                        `student_id` bigint unsigned NOT NULL,
                        `teacher_user_id` bigint unsigned NULL,
                        `teacher_name` varchar(255) NULL,
                        `category` varchar(60) NOT NULL DEFAULT 'general',
                        `remark` text NOT NULL,
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        `deleted_at` timestamp NULL,
                        KEY `sr_student_idx` (`student_id`),
                        KEY `sr_teacher_idx` (`teacher_user_id`)
                    )"
                );
            }
        } catch (\Throwable) {
            // Non-blocking fallback
        }
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}

