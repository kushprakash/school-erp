<?php

namespace App\Models;

class Setting extends TenantModel
{
    protected $fillable = [
        'school_id',
        'key_name',
        'key_value',
    ];
}
