<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloodGroup extends TenantModel
{
    use SoftDeletes;

    protected $fillable = ['branch_id', 'name', 'created_by', 'updated_by'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
