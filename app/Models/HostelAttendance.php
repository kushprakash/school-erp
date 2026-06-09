<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostelAttendance extends TenantModel
{
    protected $table = 'hostel_attendance';

    protected $fillable = [
        'branch_id', 'hostel_id', 'student_id', 'attendance_date', 'status', 'remarks', 'created_by'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }
}
