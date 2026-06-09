<?php

namespace App\Models;

class LiveRecording extends TenantModel
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'live_recordings';

    protected $fillable = [
        'branch_id',
        'live_class_id',
        'title',
        'video_source',
        'video_id',
        'video_url',
        'created_by',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function liveClass()
    {
        return $this->belongsTo(LiveClass::class, 'live_class_id');
    }
}
