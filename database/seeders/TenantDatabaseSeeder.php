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
            ['name' => 'manage_expenses', 'group_name' => 'Expenses'],
            ['name' => 'manage_inventory', 'group_name' => 'Inventory'],
            ['name' => 'manage_library', 'group_name' => 'Library'],
            ['name' => 'manage_certificates', 'group_name' => 'Certificates'],
            ['name' => 'manage_id_cards', 'group_name' => 'ID Cards'],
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

        // 5. Create Default Certificate Templates for each Branch
        $branches = \App\Models\Branch::all();
        foreach ($branches as $branch) {
            $defaultTemplates = [
                [
                    'name' => 'Default Bonafide Certificate',
                    'type' => 'bonafide',
                    'header_text' => 'BONAFIDE CERTIFICATE',
                    'sub_header_text' => 'TO WHOMSOEVER IT MAY CONCERN',
                    'body_text' => '<p>This is to certify that <strong>[STUDENT_NAME]</strong>, son/daughter of <strong>[FATHER_NAME]</strong>, is a bonafide student of this school studying in class <strong>[CLASS]</strong>, section <strong>[SECTION]</strong>, under admission number <strong>[ADMISSION_NO]</strong> during the academic year <strong>[ACADEMIC_YEAR]</strong>.</p><p>His/Her date of birth according to the school records is <strong>[DOB]</strong>.</p><p>We wish him/her all the success in his/her future endeavors.</p>',
                    'footer_text' => 'Principal Signature',
                ],
                [
                    'name' => 'Default Character Certificate',
                    'type' => 'character',
                    'header_text' => 'CHARACTER CERTIFICATE',
                    'sub_header_text' => 'TO WHOMSOEVER IT MAY CONCERN',
                    'body_text' => '<p>This is to certify that <strong>[STUDENT_NAME]</strong>, son/daughter of <strong>[FATHER_NAME]</strong>, was a student of this institution studying in class <strong>[CLASS]</strong>, section <strong>[SECTION]</strong>. During his/her tenure in this school, his/her character and conduct have been found to be <strong>GOOD</strong>.</p><p>To the best of my knowledge, he/she bears a good moral character.</p>',
                    'footer_text' => 'Principal Signature',
                ],
                [
                    'name' => 'Default Transfer Certificate',
                    'type' => 'transfer',
                    'header_text' => 'TRANSFER CERTIFICATE (TC)',
                    'sub_header_text' => 'SCHOOL LEAVING CERTIFICATE',
                    'body_text' => '<p>This is to certify that <strong>[STUDENT_NAME]</strong>, Roll No: <strong>[ROLL_NO]</strong>, Father\'s Name: <strong>[FATHER_NAME]</strong>, was admitted to this institution in Class <strong>[CLASS]</strong> under Admission No: <strong>[ADMISSION_NO]</strong>.</p><p>He/She has successfully passed the academic session of year <strong>[ACADEMIC_YEAR]</strong> and is leaving the institution due to personal reasons.</p><p>All dues to the institution have been cleared up to date.</p>',
                    'footer_text' => 'Authorized Signatory',
                ],
                [
                    'name' => 'Default Migration Certificate',
                    'type' => 'migration',
                    'header_text' => 'MIGRATION CERTIFICATE',
                    'sub_header_text' => 'BOARD OF SECONDARY EDUCATION',
                    'body_text' => '<p>This is to certify that <strong>[STUDENT_NAME]</strong>, son/daughter of <strong>[FATHER_NAME]</strong>, Roll No: <strong>[ROLL_NO]</strong>, has been a student of this institution in Class <strong>[CLASS]</strong>, Section <strong>[SECTION]</strong>. This institution has no objection to his/her continuing education at any other recognized board or university.</p><p>We wish him/her a bright future.</p>',
                    'footer_text' => 'Principal / Registrar',
                ],
            ];

            foreach ($defaultTemplates as $tpl) {
                \App\Models\CertificateTemplate::updateOrCreate(
                    ['branch_id' => $branch->id, 'type' => $tpl['type']],
                    [
                        'name' => $tpl['name'],
                        'header_text' => $tpl['header_text'],
                        'sub_header_text' => $tpl['sub_header_text'],
                        'body_text' => $tpl['body_text'],
                        'footer_text' => $tpl['footer_text'],
                    ]
                );
            }
        }

        // 6. Create Default ID Card Templates for each Branch
        $branches = \App\Models\Branch::all();
        foreach ($branches as $branch) {
            $defaultIdTemplates = [
                [
                    'name'              => 'Default Student ID Card (Portrait)',
                    'holder_type'       => 'student',
                    'orientation'       => 'portrait',
                    'card_bg_color'     => '#1e3a5f',
                    'header_text_color' => '#ffffff',
                    'body_text_color'   => '#1a1a2e',
                    'accent_color'      => '#f0c040',
                    'show_photo'        => true,
                    'show_name'         => true,
                    'show_class_section'=> true,
                    'show_roll_no'      => true,
                    'show_dob'          => true,
                    'show_blood_group'  => true,
                    'show_contact'      => true,
                    'show_admission_no' => true,
                    'show_qr_code'      => true,
                    'show_barcode'      => false,
                    'show_validity'     => false,
                    'footer_title'      => 'School Administration',
                ],
                [
                    'name'              => 'Default Staff ID Card (Portrait)',
                    'holder_type'       => 'staff',
                    'orientation'       => 'portrait',
                    'card_bg_color'     => '#1a2744',
                    'header_text_color' => '#ffffff',
                    'body_text_color'   => '#1a1a2e',
                    'accent_color'      => '#e8a020',
                    'show_photo'        => true,
                    'show_name'         => true,
                    'show_class_section'=> false,
                    'show_roll_no'      => false,
                    'show_dob'          => false,
                    'show_blood_group'  => true,
                    'show_contact'      => true,
                    'show_admission_no' => false,
                    'show_qr_code'      => true,
                    'show_barcode'      => false,
                    'show_validity'     => false,
                    'footer_title'      => 'Human Resources',
                ],
            ];

            foreach ($defaultIdTemplates as $tpl) {
                \App\Models\IdCardTemplate::updateOrCreate(
                    ['branch_id' => $branch->id, 'name' => $tpl['name']],
                    $tpl
                );
            }
        }
    }
}
