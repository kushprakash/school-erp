<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamSubject extends TenantModel
{
    protected $table = 'exam_subjects';

    protected $fillable = [
        'branch_id',
        'session_id',
        'exam_id',
        'class_id',
        'subject_id',
        'max_marks',
        'passing_marks',
        'exam_date',
        'start_time',
        'end_time',
        'created_by',
        'updated_by',
        'status',
    ];

    protected $casts = [
        'max_marks' => 'decimal:2',
        'passing_marks' => 'decimal:2',
        'exam_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
