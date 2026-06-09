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

    protected static function booted()
    {
        static::created(function ($branch) {
            $defaultDepartments = ['Academics', 'Administration', 'Finance', 'Human Resource', 'Transport', 'Security'];
            $defaultDesignations = ['Principal', 'Vice Principal', 'Teacher', 'Accountant', 'Receptionist', 'Driver', 'Librarian'];

            foreach ($defaultDepartments as $dept) {
                Department::create([
                    'branch_id' => $branch->id,
                    'name' => $dept,
                ]);
            }

            foreach ($defaultDesignations as $desg) {
                Designation::create([
                    'branch_id' => $branch->id,
                    'name' => $desg,
                ]);
            }
        });
    }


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
