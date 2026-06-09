<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicSession extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    
    protected $fillable = [
        'branch_id',
        'session_name',
        'start_date',
        'end_date',
        'is_current',
        'created_by',
        'updated_by',
        'status',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
