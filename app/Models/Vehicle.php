<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'vehicle_no', 'vehicle_model', 'driver_id', 'chassis_no', 'registration_no', 'insurance_expiry_date', 'status', 'created_by', 'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
