<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentTestAttempt extends TenantModel
{
    protected $table = 'student_test_attempts';

    protected $fillable = [
        'test_id',
        'student_id',
        'branch_id',
        'session_id',
        'started_at',
        'submitted_at',
        'answers',
        'obtained_marks',
        'total_marks',
        'percentage',
        'grade',
        'rank',
        'is_evaluated',
        'result_status',
        'feedback',
    ];

    protected $casts = [
        'answers' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'obtained_marks' => 'decimal:2',
        'total_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
        'is_evaluated' => 'boolean',
    ];

    public function test(): BelongsTo
    {
        return $this->belongsTo(OnlineTest::class, 'test_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }
}
