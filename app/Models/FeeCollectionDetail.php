<?php

namespace App\Models;

class FeeCollectionDetail extends TenantModel
{
    protected $fillable = [
        'fee_collection_id',
        'fee_type_id',
        'month',
        'year',
        'amount',
    ];

    public function collection()
    {
        return $this->belongsTo(FeeCollection::class, 'fee_collection_id');
    }

    public function feeType()
    {
        return $this->belongsTo(FeeType::class);
    }
}
