<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoCategory extends TenantModel
{
    use SoftDeletes;

    protected $table = 'video_categories';

    protected $fillable = [
        'branch_id',
        'name',
        'description',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function videoClasses(): HasMany
    {
        return $this->hasMany(VideoClass::class, 'category_id');
    }
}
