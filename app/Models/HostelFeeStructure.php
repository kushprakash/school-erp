<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostelFeeStructure extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'hostel_id', 'room_type', 'monthly_fee', 'status', 'created_by', 'updated_by'
    ];

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }
}
