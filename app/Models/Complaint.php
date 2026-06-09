<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'complaint_by',
        'complaint_type',
        'phone',
        'date',
        'description',
        'action_taken',
        'assigned_to',
        'status',
        'source',
        'note',
        'created_by',
        'updated_by'
    ];
}

