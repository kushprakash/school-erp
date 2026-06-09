<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionReply extends TenantModel
{
    use SoftDeletes;

    protected $table = 'question_replies';

    protected $fillable = [
        'question_id',
        'user_id', // staff/teacher ID
        'student_id', // student ID
        'reply_text',
        'voice_path',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(QuestionAttachment::class, 'question_reply_id');
    }
}
