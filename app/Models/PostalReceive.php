<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostalReceive extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'from_title',
        'reference_no',
        'address',
        'to_title',
        'date',
        'note',
        'created_by',
        'updated_by'
    ];
}

