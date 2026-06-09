<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAttendance extends TenantModel
{
    protected $table = 'student_attendance';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'attendance_date',
        'status',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'attendance_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
