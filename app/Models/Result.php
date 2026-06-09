<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends TenantModel
{
    protected $table = 'results';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'class_id',
        'section_id',
        'exam_id',
        'total_max_marks',
        'total_obtained_marks',
        'percentage',
        'grade',
        'result_status',
        'remarks',
        'created_by',
        'updated_by',
        'status',
    ];

    protected $casts = [
        'total_max_marks' => 'decimal:2',
        'total_obtained_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
