<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OnlineTest extends TenantModel
{
    protected $table = 'online_tests';

    protected $fillable = [
        'branch_id',
        'session_id',
        'class_id',
        'section_id',
        'title',
        'description',
        'test_type',
        'duration_minutes',
        'total_marks',
        'passing_marks',
        'has_negative_marking',
        'negative_mark',
        'start_datetime',
        'end_datetime',
        'is_published',
        'created_by',
    ];

    protected $casts = [
        'has_negative_marking' => 'boolean',
        'is_published' => 'boolean',
        'total_marks' => 'decimal:2',
        'passing_marks' => 'decimal:2',
        'negative_mark' => 'decimal:2',
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function testQuestions(): HasMany
    {
        return $this->hasMany(TestQuestion::class, 'test_id');
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(QuestionBank::class, 'test_questions', 'test_id', 'question_id')
                    ->withPivot('marks', 'sort_order')
                    ->withTimestamps();
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(StudentTestAttempt::class, 'test_id');
    }
}
