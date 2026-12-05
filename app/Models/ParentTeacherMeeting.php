<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ParentTeacherMeeting extends TenantModel
{
    use SoftDeletes;

    protected $table = 'parent_teacher_meetings';

    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'section_id',
        'student_id',
        'teacher_user_id',
        'teacher_name',
        'title',
        'meeting_date',
        'start_time',
        'end_time',
        'location',
        'notes',
        'status',
    ];

    protected $casts = [
        'meeting_date' => 'date',
    ];

    public static function ensureTableExists(): void
    {
        try {
            $schema = Schema::connection('tenant');
            if (!$schema->hasTable('parent_teacher_meetings')) {
                DB::connection('tenant')->statement(
                    "CREATE TABLE IF NOT EXISTS `parent_teacher_meetings` (
                        `id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
                        `branch_id` bigint unsigned NOT NULL DEFAULT 1,
                        `session_id` bigint unsigned NULL,
                        `class_id` bigint unsigned NOT NULL,
                        `section_id` bigint unsigned NULL,
                        `student_id` bigint unsigned NULL,
                        `teacher_user_id` bigint unsigned NULL,
                        `teacher_name` varchar(255) NULL,
                        `title` varchar(255) NOT NULL,
                        `meeting_date` date NOT NULL,
                        `start_time` varchar(20) NULL,
                        `end_time` varchar(20) NULL,
                        `location` varchar(255) NULL,
                        `notes` text NULL,
                        `status` varchar(30) NOT NULL DEFAULT 'scheduled',
                        `created_at` timestamp NULL,
                        `updated_at` timestamp NULL,
                        `deleted_at` timestamp NULL,
                        KEY `ptm_class_idx` (`class_id`, `section_id`),
                        KEY `ptm_student_idx` (`student_id`)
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

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}

