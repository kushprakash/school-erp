<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default subscription plans
        $plans = [
            [
                'name' => 'Basic Plan',
                'price' => 99.00,
                'max_students' => 200,
                'max_branches' => 2,
                'max_users' => 10,
                'features_json' => ['view_dashboard', 'manage_students', 'manage_attendance'],
                'status' => 'active',
            ],
            [
                'name' => 'Premium Plan',
                'price' => 199.00,
                'max_students' => 500,
                'max_branches' => 5,
                'max_users' => 30,
                'features_json' => ['view_dashboard', 'manage_students', 'manage_attendance', 'manage_fees', 'manage_exams', 'manage_videos', 'manage_live_classes', 'manage_questions', 'manage_notices'],
                'status' => 'active',
            ],
            [
                'name' => 'Ultimate Plan',
                'price' => 399.00,
                'max_students' => 9999, // unlimited
                'max_branches' => 20,
                'max_users' => 100,
                'features_json' => ['view_dashboard', 'manage_branches', 'manage_students', 'manage_teachers', 'manage_attendance', 'manage_fees', 'manage_exams', 'manage_homeworks', 'manage_videos', 'manage_live_classes', 'manage_questions', 'manage_notices', 'manage_settings'],
                'status' => 'active',
            ]
        ];

        foreach ($plans as $p) {
            \App\Models\Plan::updateOrCreate(['name' => $p['name']], $p);
        }

        // Seed default super admin
        \App\Models\SuperAdmin::updateOrCreate(
            ['email' => 'admin@schoolwala.com'],
            [
                'name' => 'Super Admin',
                'password' => 'password',
                'role' => 'super_admin',
                'status' => 'active',
            ]
        );
    }
}
