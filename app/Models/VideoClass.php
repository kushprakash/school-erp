<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoClass extends TenantModel
{
    use SoftDeletes;

    protected $table = 'video_classes';

    protected $fillable = [
        'branch_id',
        'category_id',
        'playlist_id',
        'class_id',
        'subject_id',
        'title',
        'chapter_name',
        'description',
        'video_source',
        'video_id',
        'video_url',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(VideoCategory::class, 'category_id');
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(VideoPlaylist::class, 'playlist_id');
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function watchLogs(): HasMany
    {
        return $this->hasMany(VideoWatchLog::class, 'video_class_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(VideoAssignment::class, 'video_class_id');
    }
}
