<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageLog extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'sender_id',
        'receiver_type',
        'receiver_id',
        'type',
        'recipient',
        'subject',
        'message',
        'status',
        'error_message'
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        if ($this->receiver_type === 'student') {
            return $this->belongsTo(Student::class, 'receiver_id');
        } elseif ($this->receiver_type === 'parent') {
            return $this->belongsTo(Family::class, 'receiver_id');
        }
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
