<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateTemplate extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'name',
        'type',
        'header_text',
        'sub_header_text',
        'body_text',
        'footer_text',
        'background_image',
        'signature_image',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function issuedCertificates(): HasMany
    {
        return $this->hasMany(StudentCertificate::class);
    }
}
