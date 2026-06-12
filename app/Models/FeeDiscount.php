<?php

namespace App\Models;

class FeeDiscount extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'student_id',
        'type',
        'mode',
        'amount',
        'applicable_month',
        'applicable_year',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
