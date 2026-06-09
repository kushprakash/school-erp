<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends TenantModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'branch_id',
        'name',
        'code',
        'created_by',
        'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class, 'class_id');
    }
}
