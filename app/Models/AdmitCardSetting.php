<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmitCardSetting extends TenantModel
{
    protected $table = 'admit_card_settings';

    protected $fillable = [
        'branch_id',
        'session_id',
        'exam_id',
        'center_name',
        'center_code',
        'allowed_materials',
        'instructions',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
