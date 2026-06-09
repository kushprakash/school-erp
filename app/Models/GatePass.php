<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GatePass extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'type',
        'user_type_id',
        'name',
        'phone',
        'reason',
        'date',
        'out_time',
        'actual_in_time',
        'note',
        'created_by',
        'updated_by'
    ];
}

