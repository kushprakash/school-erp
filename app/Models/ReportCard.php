<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCard extends TenantModel
{
    protected $table = 'report_cards';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'class_id',
        'section_id',
        'exam_id',
        'report_card_no',
        'issue_date',
        'is_published',
        'attendance_percentage',
        'co_scholastic_grades',
        'teacher_remarks',
        'created_by',
        'updated_by',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'is_published' => 'boolean',
        'attendance_percentage' => 'decimal:2',
        'co_scholastic_grades' => 'array',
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
