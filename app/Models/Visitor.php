<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visitor extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'name',
        'phone',
        'id_card',
        'purpose',
        'to_meet',
        'date',
        'in_time',
        'out_time',
        'note',
        'created_by',
        'updated_by'
    ];
}

