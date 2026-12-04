<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentLeave extends TenantModel
{
    use SoftDeletes;

    protected $table = 'student_leaves';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'applied_by_role',
        'applied_by_name',
        'leave_type',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'attachment_path',
        'status',
        'admin_remarks',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('student_leaves')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `student_leaves` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `session_id` bigint unsigned NULL,
                        `student_id` bigint unsigned NOT NULL,
                        `applied_by_role` varchar(20) NOT NULL DEFAULT 'student',
                        `applied_by_name` varchar(255) NULL,
                        `leave_type` varchar(100) NOT NULL DEFAULT 'Sick Leave',
                        `start_date` date NOT NULL,
                        `end_date` date NOT NULL,
                        `total_days` int NOT NULL DEFAULT 1,
                        `reason` text NOT NULL,
                        `attachment_path` varchar(255) NULL,
                        `status` varchar(30) NOT NULL DEFAULT 'pending',
                        `admin_remarks` text NULL,
                        `reviewed_by` bigint unsigned NULL,
                        `reviewed_at` timestamp NULL,
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        `deleted_at` timestamp NULL,
                        KEY `student_leaves_branch_idx` (`branch_id`),
                        KEY `student_leaves_student_idx` (`student_id`)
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

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

