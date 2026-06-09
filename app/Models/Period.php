<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Period extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'periods';
    protected $fillable = ['branch_id', 'name', 'start_time', 'end_time', 'created_by', 'updated_by'];

    // Relationships can be added here
}
