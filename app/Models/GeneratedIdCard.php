<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class GeneratedIdCard extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'id_card_template_id',
        'holder_type',
        'holder_id',
        'card_number',
        'generated_date',
        'created_by',
    ];

    protected $casts = [
        'generated_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(IdCardTemplate::class, 'id_card_template_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'holder_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'holder_id');
    }

    /**
     * Convenience accessor: returns the underlying holder (Student or Employee).
     */
    public function getHolderAttribute()
    {
        if ($this->holder_type === 'student') {
            return $this->student;
        }
        return $this->employee;
    }
}
