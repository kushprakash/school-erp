<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestQuestion extends TenantModel
{
    protected $table = 'test_questions';

    protected $fillable = [
        'test_id',
        'question_id',
        'marks',
        'sort_order',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
    ];

    public function test(): BelongsTo
    {
        return $this->belongsTo(OnlineTest::class, 'test_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class, 'question_id');
    }
}
