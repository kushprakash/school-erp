<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentStatusHistory extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';

    protected $fillable = [
        'branch_id', 'session_id', 'student_id', 'class_id', 'section_id',
        'status', 'action_date', 'remarks', 'created_by'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicSession()
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}
