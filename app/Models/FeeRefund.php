<?php

namespace App\Models;

class FeeRefund extends TenantModel
{
    protected $fillable = [
        'branch_id',
        'fee_collection_id',
        'refund_amount',
        'refund_reason',
        'refund_date',
        'refunded_by',
    ];

    protected $casts = [
        'refund_date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function collection()
    {
        return $this->belongsTo(FeeCollection::class, 'fee_collection_id');
    }

    public function refunder()
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }
}
