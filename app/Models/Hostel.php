<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hostel extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'name', 'type', 'address', 'intake', 'status', 'created_by', 'updated_by'
    ];

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function feeStructures(): HasMany
    {
        return $this->hasMany(HostelFeeStructure::class);
    }
}
