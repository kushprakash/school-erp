<?php

namespace App\Models;

class FeeType extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'name',
        'status',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
