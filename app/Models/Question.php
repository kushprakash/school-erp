<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends TenantModel
{
    use SoftDeletes;

    protected $table = 'questions';

    protected $fillable = [
        'branch_id',
        'session_id',
        'student_id',
        'category_id',
        'subject_id',
        'title',
        'description',
        'is_private',
        'voice_path',
        'status', // pending, active, solved
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_private' => 'boolean',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class, 'category_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(QuestionReply::class, 'question_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(QuestionAttachment::class, 'question_id');
    }
}
