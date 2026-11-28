<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'price',
        'min_students',
        'max_students',
        'max_branches',
        'max_users',
        'features_json',
        'status',
    ];

    protected $casts = [
        'features_json' => 'array',
        'price' => 'decimal:2',
    ];

    public function schools(): HasMany
    {
        return $this->hasMany(School::class);
    }
}
