<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnualExamWeightage extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'exam_id',
        'weightage',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'weightage' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
