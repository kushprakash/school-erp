<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'referral_code',
        'commission_percent',
        'status',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'commission_percent' => 'decimal:2',
        ];
    }

    public function schools(): HasMany
    {
        return $this->hasMany(School::class);
    }

    public function passbooks(): HasMany
    {
        return $this->hasMany(PartnerPassbook::class);
    }
}

