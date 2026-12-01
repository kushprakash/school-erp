<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Section extends TenantModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'branch_id',
        'class_id',
        'name',
        'created_by',
        'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
