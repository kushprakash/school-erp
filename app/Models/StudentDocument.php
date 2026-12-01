<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentDocument extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';

    protected $fillable = [
        'branch_id', 'student_id', 'document_type', 'document_name', 'document_number', 'file_path',
        'created_by', 'updated_by'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
