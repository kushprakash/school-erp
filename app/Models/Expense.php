<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'branch_id',
        'expense_category_id',
        'vendor_id',
        'title',
        'amount',
        'expense_date',
        'payment_method',
        'reference_no',
        'attachment',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(ExpenseApproval::class);
    }
}
