<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CasteCategory extends Model
{
    use SoftDeletes;

    protected $connection = 'tenant';
    protected $table = 'caste_categories';
    protected $fillable = ['branch_id', 'religion_id', 'name'];

    public function religion()
    {
        return $this->belongsTo(Religion::class);
    }

    public function castes()
    {
        return $this->hasMany(Caste::class, 'category_id');
    }
}

