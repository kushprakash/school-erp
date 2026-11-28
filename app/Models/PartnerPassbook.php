<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerPassbook extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'partner_id',
        'school_id',
        'subscription_id',
        'type',
        'plan_name',
        'plan_amount',
        'commission_percent',
        'commission_amount',
        'payout_date',
        'payout_status',
        'utr_number',
        'credited_at',
    ];

    protected function casts(): array
    {
        return [
            'plan_amount' => 'decimal:2',
            'commission_percent' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'payout_date' => 'date',
            'credited_at' => 'datetime',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}

