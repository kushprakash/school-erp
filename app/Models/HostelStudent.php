<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostelStudent extends TenantModel
{
    use SoftDeletes;

    protected $table = 'hostel_students';

    protected $fillable = [
        'branch_id', 'session_id', 'student_id', 'hostel_id', 'block_id', 'room_id', 'bed_id',
        'monthly_fee', 'allotment_date', 'vacate_date', 'status', 'created_by', 'updated_by'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id');
    }
}
