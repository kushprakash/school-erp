<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransportRoute extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'route_title', 'start_place', 'end_place', 'distance', 'status', 'created_by', 'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(RouteFeeStructure::class, 'route_id');
    }
}
