<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Driver extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'name', 'license_no', 'phone', 'address', 'status', 'created_by', 'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
