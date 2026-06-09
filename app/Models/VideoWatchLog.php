<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoWatchLog extends TenantModel
{
    protected $table = 'video_watch_logs';

    protected $fillable = [
        'branch_id',
        'student_id',
        'video_class_id',
        'watch_duration',
        'last_position',
        'completed',
    ];

    protected $casts = [
        'completed' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function videoClass(): BelongsTo
    {
        return $this->belongsTo(VideoClass::class, 'video_class_id');
    }
}
