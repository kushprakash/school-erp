<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FollowUp extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'followups';

    protected $fillable = [
        'branch_id',
        'session_id',
        'enquiry_id',
        'follow_up_date',
        'next_follow_up_date',
        'response',
        'status',
        'created_by',
        'updated_by'
    ];

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class);
    }
}
