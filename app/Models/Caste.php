<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caste extends Model
{
    use SoftDeletes;

    protected $connection = 'tenant';
    protected $fillable = ['branch_id', 'religion_id', 'category_id', 'name'];

    public function religion()
    {
        return $this->belongsTo(Religion::class);
    }

    public function category()
    {
        return $this->belongsTo(CasteCategory::class, 'category_id');
    }
}
