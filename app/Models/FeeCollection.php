<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeCollection extends TenantModel
{
    protected $table = 'fee_collections';

    protected $fillable = [
        'branch_id',
        'student_id',
        'amount',
        'payment_mode',
        'receipt_no',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
