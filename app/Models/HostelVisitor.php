<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HostelVisitor extends TenantModel
{
    protected $table = 'hostel_visitors';

    protected $fillable = [
        'branch_id', 'hostel_id', 'visitor_name', 'phone', 'relation', 'student_id', 'check_in', 'check_out', 'note', 'created_by', 'updated_by'
    ];

    public function hostel(): BelongsTo
    {
        return $this->belongsTo(Hostel::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
