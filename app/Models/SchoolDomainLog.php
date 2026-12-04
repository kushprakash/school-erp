<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolDomainLog extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'school_domain_id',
        'step',
        'status',
        'message',
    ];

    public function schoolDomain(): BelongsTo
    {
        return $this->belongsTo(SchoolDomain::class, 'school_domain_id');
    }
}
