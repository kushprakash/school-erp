<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'user_id',
        'department_id',
        'designation_id',
        'employee_code',
        'name',
        'email',
        'mobile',
        'gender',
        'dob',
        'joining_date',
        'basic_salary',
        'qualification',
        'experience',
        'photo',
        'blood_group',
        'address',
        'status', // active, suspended, resigned, retired
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'dob' => 'date',
        'joining_date' => 'date',
        'basic_salary' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(EmployeeAttendance::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(EmployeeLeave::class);
    }

    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    public function increments(): HasMany
    {
        return $this->hasMany(EmployeeIncrement::class)->orderBy('increment_date', 'desc');
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(EmployeePromotion::class)->orderBy('promotion_date', 'desc');
    }
}
