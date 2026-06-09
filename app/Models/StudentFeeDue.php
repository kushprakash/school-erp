<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentFeeDue extends TenantModel
{
    use SoftDeletes;
    protected $table = 'student_fee_dues';

    protected $fillable = [
        'branch_id', 'session_id', 'student_id', 'fee_head_id', 'amount', 'due_date', 'month_name', 'status', 'paid_amount'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function feeHead(): BelongsTo
    {
        return $this->belongsTo(FeeHead::class, 'fee_head_id');
    }
}
