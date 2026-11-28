<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'school_id',
        'school_name',
        'school_code',
        'tagline',
        'image_url',
        'caption',
        'status',
    ];
}

