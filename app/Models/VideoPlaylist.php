<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoPlaylist extends TenantModel
{
    use SoftDeletes;

    protected $table = 'video_playlists';

    protected $fillable = [
        'branch_id',
        'name',
        'description',
        'class_id',
        'subject_id',
        'created_by',
        'updated_by',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function videoClasses(): HasMany
    {
        return $this->hasMany(VideoClass::class, 'playlist_id')->orderBy('sort_order', 'asc');
    }
}
