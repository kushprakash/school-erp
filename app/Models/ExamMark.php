<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamMark extends TenantModel
{
    protected $table = 'exam_marks';

    protected $fillable = [
        'branch_id',
        'session_id',
        'exam_id',
        'subject_id',
        'student_id',
        'marks_obtained',
        'created_by',
        'updated_by',
        'status',
    ];

    protected $casts = [
        'marks_obtained' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
