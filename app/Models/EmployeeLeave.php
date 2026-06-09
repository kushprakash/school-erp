<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeLeave extends TenantModel
{
    use SoftDeletes;

    protected $table = 'employee_leaves';

    protected $fillable = [
        'branch_id',
        'employee_id',
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'status', // pending, approved, rejected
        'approved_by',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
