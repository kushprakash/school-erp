<?php

namespace App\Models;

class FeeCollection extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'receipt_no',
        'total_amount',
        'payment_mode',
        'payment_date',
        'remarks',
        'status',
        'collected_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function session()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function details()
    {
        return $this->hasMany(FeeCollectionDetail::class);
    }

    public function collector()
    {
        return $this->belongsTo(User::class, 'collected_by');
    }
}
