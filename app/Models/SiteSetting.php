<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $connection = 'mysql';

    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'site_name' => 'SchoolWala ERP',
            'tagline' => 'Cloud School ERP & Student Management Platform',
            'logo_url' => '',
            'footer_logo_url' => '',
            'favicon_url' => '',
            'meta_title' => 'SchoolWala ERP — Complete School Management, Fee Billing & Online Exam Software',
            'meta_description' => 'All-in-one Multi-Tenant School ERP software with isolated databases, fee counter, smart attendance, online exams, HR payroll, transport & hostel.',
            'meta_keywords' => 'school erp, school management software, fee billing software, student attendance, online exam cbt',
            'hero_subtitle' => 'Your Best School ERP & Fee Management Provider awaits you! Discover sub-50ms fee receipts, WhatsApp parent alerts, smart attendance, and isolated school databases tailored to your institution.',
            'about_title' => 'Built for High-Speed Indian Schools & Multi-Branch Institutions',
            'about_description' => 'We empower schools, coaching institutes, and multi-branch academies with automated admissions, zero-error fee ledgers, CBSE/ICSE report cards, and real-time parent communication.',
            'footer_description' => 'Complete Cloud School ERP platform with isolated tenant databases, instant fee receipts, smart attendance, exams, HR payroll, and campus operations.',
            'company_name' => 'SchoolWala ERP Technologies',
            'contact_address' => 'Main Campus Tech Park, Boring Road, Patna, Bihar 800001',
            'contact_phone' => '+91 9546042639',
            'contact_email' => 'contact@schoolwala.com',
            'whatsapp_number' => '919546042639',
            'upi_vpa' => 'schoolwala@paytm',
            'upi_merchant_name' => 'SchoolWala ERP',
            'google_map_embed' => 'https://www.google.com/maps?q=Patna,Bihar&output=embed',
            'cin_number' => 'U58200BR2024PTC069015',
            'gstin_number' => '10AAICE1567H1ZX',
            'copyright_text' => '© 2026 SchoolWala ERP. All rights reserved.',
        ];
    }

    public static function getAllWithDefaults(): array
    {
        $stored = static::pluck('value', 'key')->toArray();
        return array_merge(static::defaults(), array_filter($stored, fn ($v) => $v !== null));
    }
}

