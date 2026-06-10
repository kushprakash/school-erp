<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'title',
        'author',
        'publisher',
        'isbn',
        'subject',
        'rack_no',
        'quantity',
        'available_quantity',
        'price',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function issues(): HasMany
    {
        return $this->hasMany(BookIssue::class);
    }
}
