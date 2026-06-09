<?php

namespace App\Models;

class LiveClassAttendance extends TenantModel
{
    protected $table = 'live_class_attendance';

    protected $fillable = [
        'branch_id',
        'live_class_id',
        'student_id',
        'joined_at',
        'left_at',
        'duration',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function liveClass()
    {
        return $this->belongsTo(LiveClass::class, 'live_class_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
