<?php

namespace App\Models;

class FeeAssignment extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'student_id',
        'fee_structure_id',
        'start_month',
        'end_month',
        'effective_date',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }
}
