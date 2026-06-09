<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'name',
        'phone',
        'email',
        'address',
        'enquiry_date',
        'next_follow_up_date',
        'source',
        'class_id',
        'status',
        'created_by',
        'updated_by'
    ];
}

