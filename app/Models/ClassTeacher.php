<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassTeacher extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'class_teachers';
    protected $fillable = ['branch_id', 'session_id', 'class_id', 'section_id', 'teacher_id', 'created_by', 'updated_by'];

    // Relationships can be added here
}
