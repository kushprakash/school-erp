<?php

namespace App\Models;

class LiveClassStudent extends TenantModel
{
    protected $table = 'live_class_students';

    protected $fillable = [
        'live_class_id',
        'student_id',
    ];

    public function liveClass()
    {
        return $this->belongsTo(LiveClass::class, 'live_class_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
