<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeworkAttachment extends TenantModel
{
    protected $table = 'homework_attachments';

    protected $fillable = [
        'homework_id',
        'homework_submission_id',
        'file_path',
        'file_name',
        'file_type',
    ];

    public function homework(): BelongsTo
    {
        return $this->belongsTo(Homework::class, 'homework_id');
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(HomeworkSubmission::class, 'homework_submission_id');
    }
}
