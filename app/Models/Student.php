<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends TenantModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id', 'family_id', 'admission_no', 'name',
        'dob', 'gender', 'blood_group', 'category', 'religion', 'caste', 'aadhar_no',
        'student_mobile', 'student_email', 'photo', 'status', 'admission_date',
        'user_id', 'created_by', 'updated_by'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function feeCollections(): HasMany
    {
        return $this->hasMany(FeeCollection::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function academics()
    {
        return $this->hasMany(StudentAcademic::class);
    }

    public function currentAcademic()
    {
        // Only active (studying) records — promoted/detained are historical
        return $this->hasOne(StudentAcademic::class)
                    ->where('status', 'studying')
                    ->latestOfMany();
    }

    public function promotedAcademics()
    {
        // All historical (promoted/detained) records across sessions
        return $this->hasMany(StudentAcademic::class)->where('status', 'promoted');
    }

    public function documents()
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function feeDues()
    {
        return $this->hasMany(StudentFeeDue::class);
    }

    public function transportAllocations()
    {
        return $this->hasMany(StudentTransport::class);
    }

    public function hostelAllocations()
    {
        return $this->hasMany(HostelStudent::class);
    }

    public function feeAssignments()
    {
        return $this->hasMany(FeeAssignment::class);
    }
}
