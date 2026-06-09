<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoAssignment extends TenantModel
{
    use SoftDeletes;

    protected $table = 'video_assignments';

    protected $fillable = [
        'branch_id',
        'session_id',
        'video_class_id',
        'video_playlist_id',
        'class_id',
        'section_id',
        'available_from',
        'due_date',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'available_from' => 'datetime',
        'due_date' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function videoClass(): BelongsTo
    {
        return $this->belongsTo(VideoClass::class, 'video_class_id');
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(VideoPlaylist::class, 'video_playlist_id');
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}
