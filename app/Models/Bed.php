<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bed extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'room_id', 'bed_no', 'status', 'created_by', 'updated_by'
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
