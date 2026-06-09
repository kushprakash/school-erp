<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Religion extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';
    protected $fillable = ['branch_id', 'name'];

    public function castes()
    {
        return $this->hasMany(Caste::class);
    }
}
