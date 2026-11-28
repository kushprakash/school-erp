<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class School extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'school_code',
        'school_name',
        'owner_name',
        'mobile',
        'email',
        'logo',
        'favicon',
        'theme_color',
        'database_name',
        'database_host',
        'database_username',
        'database_password',
        'subdomain',
        'custom_domain',
        'status',
        'plan_id',
        'partner_id',
        'referral_code_used',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function latestSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function domains(): HasMany
    {
        return $this->hasMany(SchoolDomain::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function statistics(): HasOne
    {
        return $this->hasOne(SchoolStatistic::class);
    }
}
