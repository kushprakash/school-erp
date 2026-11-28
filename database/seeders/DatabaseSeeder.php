<?php

namespace Database\Seeders;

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
        $allFeatures = [
            'Student & Admission Management',
            'Fee Collection & GST/Receipts',
            'Attendance & Biometric/RFID',
            'Exams, Marks & Report Cards',
            'HR, Payroll & Expenses',
            'Transport, Hostel & Library',
            'Online CBT, Videos & Live Class',
            'Dedicated Isolated Database',
        ];

        $plans = [
            ['name' => 'Starter (1 - 100 Students)',      'price' => 999.00,   'min_students' => 1,    'max_students' => 100,   'max_branches' => 1,  'max_users' => 10,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Basic (101 - 250 Students)',      'price' => 2000.00,  'min_students' => 101,  'max_students' => 250,   'max_branches' => 2,  'max_users' => 20,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Growth (251 - 500 Students)',     'price' => 3000.00,  'min_students' => 251,  'max_students' => 500,   'max_branches' => 3,  'max_users' => 35,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Standard (501 - 750 Students)',   'price' => 5000.00,  'min_students' => 501,  'max_students' => 750,   'max_branches' => 4,  'max_users' => 50,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Plus (751 - 1000 Students)',      'price' => 4000.00,  'min_students' => 751,  'max_students' => 1000,  'max_branches' => 5,  'max_users' => 75,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Pro (1001 - 1500 Students)',      'price' => 6000.00,  'min_students' => 1001, 'max_students' => 1500,  'max_branches' => 8,  'max_users' => 100, 'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Business (1501 - 2500 Students)', 'price' => 7500.00,  'min_students' => 1501, 'max_students' => 2500,  'max_branches' => 12, 'max_users' => 150, 'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Scale (2501 - 5000 Students)',    'price' => 10000.00, 'min_students' => 2501, 'max_students' => 5000,  'max_branches' => 20, 'max_users' => 250, 'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Enterprise (5001 - 7500)',        'price' => 12000.00, 'min_students' => 5001,  'max_students' => 7500,  'max_branches' => 35, 'max_users' => 400,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Mega Campus (7501 - 10000)',      'price' => 15000.00, 'min_students' => 7501,  'max_students' => 10000, 'max_branches' => 50, 'max_users' => 999,  'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'University (10001 - 15000)',      'price' => 25000.00, 'min_students' => 10001, 'max_students' => 15000, 'max_branches' => 75, 'max_users' => 1500, 'features_json' => $allFeatures, 'status' => 'active'],
            ['name' => 'Global Group (15001 - 20000)',    'price' => 30000.00, 'min_students' => 15001, 'max_students' => 20000, 'max_branches' => 100,'max_users' => 2500, 'features_json' => $allFeatures, 'status' => 'active'],
        ];

        // Remove old demo plans not used by any school
        $keepNames = array_column($plans, 'name');
        \App\Models\Plan::whereNotIn('name', $keepNames)->doesntHave('schools')->delete();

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

        // Seed default dynamic blogs
        $blogs = [
            [
                'title' => 'How Multi-Tenant Isolated Databases Protect School Data',
                'slug' => 'multi-tenant-isolated-databases-school-data',
                'category' => 'Security & Cloud',
                'read_time' => '4 min read',
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'excerpt' => 'Learn why giving every school its own dedicated MySQL database eliminates cross-tenant leaks and boosts speed.',
                'content' => "Every school institution handles sensitive student records, fee ledgers, and staff payrolls. Unlike shared-table systems, SchoolWala ERP provisions a dedicated MySQL database for each school in under 10 seconds.\n\nThis guarantees strict data isolation, instant backups, and sub-50ms query performance even during peak fee collection days.",
                'status' => 'published',
            ],
            [
                'title' => 'Automate School Bus GPS Tracking & Parent WhatsApp Alerts',
                'slug' => 'school-bus-gps-tracking-whatsapp-alerts',
                'category' => 'Transport & Safety',
                'read_time' => '5 min read',
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'excerpt' => 'Real-time Google Map bus tracking, route fee structures, and automated boarding alerts keep parents informed.',
                'content' => "Student safety during daily commutes is a top priority for parents and principals. With integrated vehicle management, driver logs, stop-wise fee structures, and live Google Map GPS tracking, schools can monitor every route in real time.\n\nParents receive instant notifications when the bus approaches their stop or when attendance is marked.",
                'status' => 'published',
            ],
            [
                'title' => 'Zero-Error Fee Counter & CBSE Report Card Generation Guide',
                'slug' => 'zero-error-fee-counter-cbse-report-cards',
                'category' => 'Fees & Academics',
                'read_time' => '3 min read',
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'excerpt' => 'Speed up morning fee queues with thermal 80mm receipts and generate bulk annual report cards in one click.',
                'content' => "Manual fee registers and spreadsheet mark sheets slow down school staff every term. SchoolWala ERP combines fee groups, fine rules, discounts, and thermal/A4 receipts into a single counter.\n\nTeachers can enter subject marks online and generate ranked CBSE/ICSE report cards and admit cards effortlessly.",
                'status' => 'published',
            ],
        ];

        foreach ($blogs as $b) {
            \App\Models\Blog::updateOrCreate(['slug' => $b['slug']], $b);
        }

        // Seed default promotion gallery slides
        $promotions = [
            [
                'school_name' => 'Delhi Public Academy',
                'school_code' => 'DPA001',
                'tagline' => '1,850+ Students • Digital Campus',
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'caption' => 'Automated Fee Counter, Smart Attendance & Parent Mobile App Live.',
                'status' => 'active',
            ],
            [
                'school_name' => 'St. Xavier International',
                'school_code' => 'SXI204',
                'tagline' => '2,400+ Students • Multi-Branch',
                'image_url' => '/images/hero-school-ecosystem-3d.jpg',
                'caption' => 'Live GPS School Bus Tracking & Instant CBSE Report Cards.',
                'status' => 'active',
            ],
            [
                'school_name' => 'Gramin Modern Pathshala',
                'school_code' => 'GMP102',
                'tagline' => '650+ Students • Isolated DB',
                'image_url' => '/images/hero-school-erp-3d.jpg',
                'caption' => '100% Paperless Admissions, Thermal Receipts & Online CBT Exams.',
                'status' => 'active',
            ],
        ];

        if (\App\Models\Promotion::count() === 0) {
            foreach ($promotions as $promo) {
                \App\Models\Promotion::create($promo);
            }
        }

        // Seed default partner account
        \App\Models\Partner::updateOrCreate(
            ['email' => 'partner@schoolwala.com'],
            [
                'name' => 'Demo Channel Partner',
                'mobile' => '9876543210',
                'password' => 'password',
                'referral_code' => 'PARTNER10',
                'commission_percent' => 20.00,
                'status' => 'active',
            ]
        );
    }
}
