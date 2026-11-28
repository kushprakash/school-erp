<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'read_time',
        'image_url',
        'excerpt',
        'content',
        'status',
    ];
}

