<?php

namespace App\Models;

class FeeStructure extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'section_id',
        'fee_group_id',
        'name',
        'total_amount',
        'applicable_months',
        'is_default',
        'status',
    ];

    protected $casts = [
        'applicable_months' => 'array',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function session()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function feeGroup()
    {
        return $this->belongsTo(FeeGroup::class);
    }

    public function feeTypes()
    {
        return $this->belongsToMany(FeeType::class, 'fee_structure_types')
                    ->withPivot('amount')
                    ->withTimestamps();
    }
}
