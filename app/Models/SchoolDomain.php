<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolDomain extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql';

    protected $fillable = [
        'school_id',
        'domain',
        'is_primary',
        'status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
