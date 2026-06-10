<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'item_id',
        'vendor_id',
        'quantity',
        'unit_price',
        'total_amount',
        'purchase_date',
        'reference_no',
        'note',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
