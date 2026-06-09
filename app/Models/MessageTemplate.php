<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MessageTemplate extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'template_name',
        'type',
        'subject',
        'content',
        'created_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
