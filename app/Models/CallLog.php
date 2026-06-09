<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CallLog extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'name',
        'phone',
        'date',
        'follow_up_date',
        'duration',
        'note',
        'description',
        'call_type',
        'created_by',
        'updated_by'
    ];
}

