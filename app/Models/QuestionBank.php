<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionBank extends TenantModel
{
    protected $table = 'question_bank';

    protected $fillable = [
        'branch_id',
        'class_id',
        'subject_id',
        'question_type',
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'marks',
        'difficulty',
        'explanation',
        'created_by',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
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

    public function testQuestions(): HasMany
    {
        return $this->hasMany(TestQuestion::class, 'question_id');
    }
}
