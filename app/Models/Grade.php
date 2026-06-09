<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends TenantModel
{
    protected $table = 'grades';

    protected $fillable = [
        'branch_id',
        'session_id',
        'grade_name',
        'min_mark',
        'max_mark',
        'grade_point',
        'remarks',
        'created_by',
        'updated_by',
        'status',
    ];

    protected $casts = [
        'min_mark' => 'decimal:2',
        'max_mark' => 'decimal:2',
        'grade_point' => 'decimal:1',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
