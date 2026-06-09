<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class House extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $table = 'houses';
    protected $fillable = ['branch_id', 'name', 'description', 'created_by', 'updated_by'];

    // Relationships can be added here
}
