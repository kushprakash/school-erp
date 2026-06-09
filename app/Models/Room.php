<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id', 'hostel_id', 'block_id', 'room_no', 'room_type', 'capacity', 'status', 'created_by', 'updated_by'
    ];

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }
}
