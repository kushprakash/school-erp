<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teacher extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'employee_code',
        'name',
        'mobile',
        'email',
        'status',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
