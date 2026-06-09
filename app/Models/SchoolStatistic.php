<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolStatistic extends Model
{
    protected $connection = 'mysql';

    protected $table = 'school_statistics';

    protected $fillable = [
        'school_id',
        'students',
        'teachers',
        'branches',
        'fee_collection',
        'last_sync',
    ];

    protected $casts = [
        'last_sync' => 'datetime',
        'fee_collection' => 'decimal:2',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
