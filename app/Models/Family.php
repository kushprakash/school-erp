<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Family extends Model
{
    use SoftDeletes;
    protected $connection = 'tenant';

    protected $fillable = [
        'branch_id', 'father_name', 'mother_name', 'father_mobile', 'mother_mobile',
        'father_occupation', 'mother_occupation', 'father_education', 'mother_education',
        'parent_email', 'address', 'primary_contact',
        'guardian_name', 'guardian_mobile', 'guardian_relation', 'user_id',
        'created_by', 'updated_by'
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
