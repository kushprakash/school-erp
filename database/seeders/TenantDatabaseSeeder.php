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

        // 5. Create Default Templates & Academic Masters for each existing Branch
        $branches = \App\Models\Branch::all();
        foreach ($branches as $branch) {
            self::seedBranchDefaults($branch->id);
        }
    }

    /**
     * Seed default Certificate Templates, ID Card Templates, Classes, Sections,
     * Subjects, Houses, and Periods for a specific branch (idempotent).
     */
    public static function seedBranchDefaults(int $branchId): void
    {
        // Certificate Templates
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
                ['branch_id' => $branchId, 'type' => $tpl['type']],
                [
                    'name' => $tpl['name'],
                    'header_text' => $tpl['header_text'],
                    'sub_header_text' => $tpl['sub_header_text'],
                    'body_text' => $tpl['body_text'],
                    'footer_text' => $tpl['footer_text'],
                ]
            );
        }

        // ID Card Templates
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
                ['branch_id' => $branchId, 'name' => $tpl['name']],
                $tpl
            );
        }

        // Default Classes & Sections
        $defaultClasses = [
            ['name' => 'Nursery',  'code' => 'NUR'],
            ['name' => 'LKG',      'code' => 'LKG'],
            ['name' => 'UKG',      'code' => 'UKG'],
            ['name' => 'Class 1',  'code' => 'CLS-01'],
            ['name' => 'Class 2',  'code' => 'CLS-02'],
            ['name' => 'Class 3',  'code' => 'CLS-03'],
            ['name' => 'Class 4',  'code' => 'CLS-04'],
            ['name' => 'Class 5',  'code' => 'CLS-05'],
            ['name' => 'Class 6',  'code' => 'CLS-06'],
            ['name' => 'Class 7',  'code' => 'CLS-07'],
            ['name' => 'Class 8',  'code' => 'CLS-08'],
            ['name' => 'Class 9',  'code' => 'CLS-09'],
            ['name' => 'Class 10', 'code' => 'CLS-10'],
            ['name' => 'Class 11', 'code' => 'CLS-11'],
            ['name' => 'Class 12', 'code' => 'CLS-12'],
        ];

        foreach ($defaultClasses as $cls) {
            $schoolClass = \App\Models\SchoolClass::firstOrCreate(
                ['branch_id' => $branchId, 'name' => $cls['name']],
                ['code' => $cls['code']]
            );

            foreach (['A', 'B'] as $secName) {
                \App\Models\Section::firstOrCreate([
                    'branch_id' => $branchId,
                    'class_id' => $schoolClass->id,
                    'name' => $secName,
                ]);
            }
        }

        // Default Subjects
        $defaultSubjects = [
            ['name' => 'English',          'code' => 'ENG'],
            ['name' => 'Hindi',            'code' => 'HIN'],
            ['name' => 'Mathematics',      'code' => 'MATH'],
            ['name' => 'Science',          'code' => 'SCI'],
            ['name' => 'Social Studies',   'code' => 'SST'],
            ['name' => 'Computer Science', 'code' => 'CS'],
            ['name' => 'General Knowledge','code' => 'GK'],
            ['name' => 'Physics',          'code' => 'PHY'],
            ['name' => 'Chemistry',        'code' => 'CHEM'],
            ['name' => 'Biology',          'code' => 'BIO'],
            ['name' => 'Accountancy',      'code' => 'ACC'],
            ['name' => 'Economics',        'code' => 'ECO'],
        ];

        foreach ($defaultSubjects as $sub) {
            \App\Models\Subject::firstOrCreate(
                ['branch_id' => $branchId, 'name' => $sub['name']],
                ['code' => $sub['code']]
            );
        }

        // Default Houses
        $defaultHouses = [
            ['name' => 'Red House',    'description' => 'Discipline, courage, and leadership'],
            ['name' => 'Blue House',   'description' => 'Wisdom, integrity, and excellence'],
            ['name' => 'Green House',  'description' => 'Growth, harmony, and teamwork'],
            ['name' => 'Yellow House', 'description' => 'Energy, creativity, and optimism'],
        ];

        foreach ($defaultHouses as $house) {
            \App\Models\House::firstOrCreate(
                ['branch_id' => $branchId, 'name' => $house['name']],
                ['description' => $house['description']]
            );
        }

        // Default Periods
        $defaultPeriods = [
            ['name' => 'Period 1',       'start_time' => '08:00:00', 'end_time' => '08:45:00'],
            ['name' => 'Period 2',       'start_time' => '08:45:00', 'end_time' => '09:30:00'],
            ['name' => 'Period 3',       'start_time' => '09:30:00', 'end_time' => '10:15:00'],
            ['name' => 'Period 4',       'start_time' => '10:15:00', 'end_time' => '11:00:00'],
            ['name' => 'Recess / Break', 'start_time' => '11:00:00', 'end_time' => '11:20:00'],
            ['name' => 'Period 5',       'start_time' => '11:20:00', 'end_time' => '12:05:00'],
            ['name' => 'Period 6',       'start_time' => '12:05:00', 'end_time' => '12:50:00'],
            ['name' => 'Period 7',       'start_time' => '12:50:00', 'end_time' => '13:35:00'],
            ['name' => 'Period 8',       'start_time' => '13:35:00', 'end_time' => '14:20:00'],
        ];

        foreach ($defaultPeriods as $period) {
            \App\Models\Period::firstOrCreate(
                ['branch_id' => $branchId, 'name' => $period['name']],
                ['start_time' => $period['start_time'], 'end_time' => $period['end_time']]
            );
        }

        // Default Religions -> Categories -> Castes (linked by religion_id & category_id)
        $defaultReligions = [
            'Hindu' => [
                'General' => ['Rajput', 'Brahmin', 'Kayastha', 'Bhumihar', 'Vaishya', 'Kshatriya'],
                'OBC'     => ['Kushwaha', 'Yadav', 'Kanu', 'Kurmi', 'Teli', 'Sonar', 'Kumhar', 'Nai', 'Kahar', 'Mallah'],
                'SC'      => ['Paswan', 'Chamar', 'Dhobi', 'Pasi', 'Musahar'],
                'ST'      => ['Gond', 'Santhal', 'Oraon', 'Munda'],
            ],
            'Islam' => [
                'General' => ['Sheikh', 'Syed', 'Pathan', 'Mughal'],
                'OBC'     => ['Ansari', 'Qureshi', 'Mansoori', 'Rayeen', 'Salmani'],
            ],
            'Sikh' => [
                'General' => ['Jat', 'Khatri', 'Arora'],
                'OBC'     => ['Ramgarhia', 'Saini'],
            ],
            'Christian' => [
                'General' => ['Roman Catholic', 'Protestant'],
                'OBC'     => ['Latin Catholic'],
            ],
            'Jain' => [
                'General' => ['Digambar', 'Shwetambar'],
            ],
            'Buddhist' => [
                'General' => ['General'],
                'SC'      => ['SC'],
                'ST'      => ['ST'],
            ],
        ];

        foreach ($defaultReligions as $religionName => $categories) {
            $religion = \App\Models\Religion::firstOrCreate([
                'branch_id' => $branchId,
                'name'      => $religionName,
            ]);

            foreach ($categories as $categoryName => $castes) {
                $category = \App\Models\CasteCategory::firstOrCreate([
                    'branch_id'   => $branchId,
                    'religion_id' => $religion->id,
                    'name'        => $categoryName,
                ]);

                foreach ($castes as $casteName) {
                    \App\Models\Caste::updateOrCreate(
                        [
                            'branch_id'   => $branchId,
                            'religion_id' => $religion->id,
                            'name'        => $casteName,
                        ],
                        [
                            'category_id' => $category->id,
                        ]
                    );
                }
            }
        }

        // Default Occupations
        $defaultOccupations = [
            'Government Service',
            'Private Job',
            'Business',
            'Agriculture / Farmer',
            'Doctor',
            'Engineer',
            'Teacher',
            'Self Employed',
            'Homemaker',
            'Other',
        ];

        foreach ($defaultOccupations as $occ) {
            \App\Models\Occupation::firstOrCreate([
                'branch_id' => $branchId,
                'name'      => $occ,
            ]);
        }

        // Default Blood Groups
        $defaultBloodGroups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
        if (\Illuminate\Support\Facades\Schema::connection('tenant')->hasTable('blood_groups')) {
            foreach ($defaultBloodGroups as $bg) {
                \App\Models\BloodGroup::firstOrCreate([
                    'branch_id' => $branchId,
                    'name'      => $bg,
                ]);
            }
        }

        // Default Education Qualifications
        $defaultEducations = [
            'Below 10th',
            '10th Pass (Matric)',
            '12th Pass (Intermediate)',
            'Diploma / ITI',
            'Graduate (BA / B.Sc / B.Com / B.Tech)',
            'Post Graduate (MA / M.Sc / M.Com / MBA)',
            'Professional (MBBS / CA / LLB)',
            'Doctorate / PhD',
            'Other',
        ];
        if (\Illuminate\Support\Facades\Schema::connection('tenant')->hasTable('educations')) {
            foreach ($defaultEducations as $edu) {
                \App\Models\Education::firstOrCreate([
                    'branch_id' => $branchId,
                    'name'      => $edu,
                ]);
            }
        }
    }
}
