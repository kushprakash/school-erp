<?php

namespace App\Models;

class StudentStatusLog extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'student_id',
        'status',
        'effective_date',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
