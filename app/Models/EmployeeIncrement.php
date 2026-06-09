<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeIncrement extends TenantModel
{
    protected $table = 'employee_increments';

    protected $fillable = [
        'branch_id',
        'employee_id',
        'previous_salary',
        'increment_amount',
        'new_salary',
        'increment_date',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'previous_salary' => 'decimal:2',
        'increment_amount' => 'decimal:2',
        'new_salary' => 'decimal:2',
        'increment_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
