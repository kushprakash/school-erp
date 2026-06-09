<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiometricLog extends TenantModel
{
    protected $table = 'biometric_logs';

    protected $fillable = [
        'branch_id',
        'device_id',
        'user_type',
        'user_id',
        'card_no',
        'log_time',
    ];

    protected $casts = [
        'log_time' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function getUserAttribute()
    {
        if ($this->user_type === 'student') {
            return Student::find($this->user_id);
        } elseif ($this->user_type === 'teacher') {
            return Teacher::find($this->user_id);
        } else {
            return User::find($this->user_id);
        }
    }
}
