<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeworkSubmission extends TenantModel
{
    use SoftDeletes;

    protected $table = 'homework_submissions';

    protected $fillable = [
        'homework_id',
        'student_id',
        'submission_date',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'submission_date' => 'datetime',
    ];

    public function homework(): BelongsTo
    {
        return $this->belongsTo(Homework::class, 'homework_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(HomeworkAttachment::class, 'homework_submission_id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(HomeworkReview::class, 'homework_submission_id');
    }
}
