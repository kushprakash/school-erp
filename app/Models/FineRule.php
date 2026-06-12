<?php

namespace App\Models;

class FineRule extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'fine_type',
        'due_date_day',
        'grace_days',
        'fine_amount',
        'status',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
