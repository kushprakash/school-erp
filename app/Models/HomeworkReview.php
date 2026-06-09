<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeworkReview extends TenantModel
{
    use SoftDeletes;

    protected $table = 'homework_reviews';

    protected $fillable = [
        'homework_submission_id',
        'marks_obtained',
        'remarks',
        'reviewed_by',
        'review_date',
    ];

    protected $casts = [
        'marks_obtained' => 'decimal:2',
        'review_date' => 'datetime',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(HomeworkSubmission::class, 'homework_submission_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
