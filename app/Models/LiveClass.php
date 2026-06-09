<?php

namespace App\Models;

class LiveClass extends TenantModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'live_classes';

    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'section_id',
        'subject_id',
        'teacher_id',
        'title',
        'description',
        'live_type',
        'start_time',
        'duration',
        'meeting_id',
        'meeting_password',
        'join_url',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_time' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function session()
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'live_class_students', 'live_class_id', 'student_id');
    }

    public function attendance()
    {
        return $this->hasMany(LiveClassAttendance::class, 'live_class_id');
    }

    public function recordings()
    {
        return $this->hasMany(LiveRecording::class, 'live_class_id');
    }
}
