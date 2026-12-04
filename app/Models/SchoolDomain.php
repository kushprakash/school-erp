<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolDomain extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';

    protected $fillable = [
        'school_id',
        'domain',
        'www_enabled',
        'verification_token',
        'dns_status',
        'ssl_status',
        'is_primary',
        'status',
        'ssl_expiry_at',
        'verified_at',
        'activated_at',
        'nginx_config_path',
        'error_message',
    ];

    protected $casts = [
        'www_enabled' => 'boolean',
        'is_primary' => 'boolean',
        'ssl_expiry_at' => 'datetime',
        'verified_at' => 'datetime',
        'activated_at' => 'datetime',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SchoolDomainLog::class, 'school_domain_id');
    }

    public function log(string $step, string $status, string $message): SchoolDomainLog
    {
        return $this->logs()->create([
            'step' => $step,
            'status' => $status,
            'message' => $message,
        ]);
    }
}
