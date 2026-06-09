<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends TenantModel
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'mobile',
        'email',
        'status',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }
}
