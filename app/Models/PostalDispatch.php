<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PostalDispatch extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_id',
        'to_title',
        'reference_no',
        'address',
        'from_title',
        'date',
        'note',
        'created_by',
        'updated_by'
    ];
}

