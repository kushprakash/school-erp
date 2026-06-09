<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Setting;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Read dynamically injected school_id from config
        $schoolId = config('tenant.current_school_id');

        if (!$schoolId) {
            throw new \Exception("school_id not set for tenant seeding!");
        }

        // 2. Create Permissions
        $permissionsData = [
            ['name' => 'view_dashboard', 'group_name' => 'Dashboard'],
            ['name' => 'manage_branches', 'group_name' => 'Branches'],
            ['name' => 'manage_students', 'group_name' => 'Students'],
            ['name' => 'manage_teachers', 'group_name' => 'Teachers'],
            ['name' => 'manage_attendance', 'group_name' => 'Attendance'],
            ['name' => 'manage_fees', 'group_name' => 'Fees'],
            ['name' => 'manage_exams', 'group_name' => 'Exams'],
            ['name' => 'manage_homeworks', 'group_name' => 'Homeworks'],
            ['name' => 'manage_videos', 'group_name' => 'Videos'],
            ['name' => 'manage_live_classes', 'group_name' => 'Live Classes'],
            ['name' => 'manage_questions', 'group_name' => 'Question Desk'],
            ['name' => 'manage_online_tests', 'group_name' => 'Online Tests'],
            ['name' => 'manage_messages', 'group_name' => 'Message Center'],
            ['name' => 'manage_notices', 'group_name' => 'Notices'],
            ['name' => 'manage_settings', 'group_name' => 'Settings'],
        ];

        $permissionIds = [];
        foreach ($permissionsData as $p) {
            $permission = Permission::updateOrCreate(
                ['name' => $p['name']],
                ['group_name' => $p['group_name']]
            );
            $permissionIds[] = $permission->id;
        }

        // 3. Create Roles
        $roles = [
            'School Admin',
            'Principal',
            'Branch Admin',
            'Teacher',
            'Accountant',
            'Student',
            'Parent',
        ];

        foreach ($roles as $roleName) {
            $role = Role::updateOrCreate(['name' => $roleName], ['status' => 'active']);

            // School Admin gets all permissions
            if ($roleName === 'School Admin') {
                $role->permissions()->sync($permissionIds);
            }
        }

        // 4. Create Default Settings (with dynamic school_id injection)
        $defaultSettings = [
            'theme_color' => '#4e73df',
            'invoice_prefix' => 'INV-',
            'receipt_prefix' => 'REC-',
            'sms_template_admission' => 'Dear Parent, your child has been admitted successfully to our school.',
            'email_template_admission' => 'Welcome to our school. We are excited to have your child join us.',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::updateOrCreate(
                ['school_id' => $schoolId, 'key_name' => $key],
                ['key_value' => $value]
            );
        }
    }
}
