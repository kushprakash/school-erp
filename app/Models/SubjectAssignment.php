<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjectAssignment extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'subject_assignments';
    protected $fillable = ['branch_id', 'session_id', 'class_id', 'subject_id', 'created_by', 'updated_by'];

    // Relationships can be added here
}
