<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAttachment extends TenantModel
{
    protected $table = 'question_attachments';

    protected $fillable = [
        'question_id',
        'question_reply_id',
        'file_path',
        'file_name',
        'file_type',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function reply(): BelongsTo
    {
        return $this->belongsTo(QuestionReply::class, 'question_reply_id');
    }
}
