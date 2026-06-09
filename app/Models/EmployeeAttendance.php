<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeAttendance extends TenantModel
{
    protected $table = 'employee_attendance';

    protected $fillable = [
        'branch_id',
        'employee_id',
        'attendance_date',
        'status', // present, absent, late, half_day, leave
        'in_time',
        'out_time',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'attendance_date' => 'date',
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
