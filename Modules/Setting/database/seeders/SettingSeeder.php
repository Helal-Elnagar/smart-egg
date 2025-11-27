<?php

namespace Modules\Setting\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Setting\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'لوحة اداره النظام',
            ],
            [
                'key' => 'site_name_en',
                'value' => 'Falcon Management System',
            ],
            [
                'key' => 'site_description',
                'value' => 'نظام متكامل لتسوق',
            ],
            [
                'key' => 'site_keywords',
                'value' => 'تسوق',
            ],

            // Contact Information
            [
                'key' => 'phone',
                'value' => '+966 50 000 0000',
            ],
            [
                'key' => 'whatsapp',
                'value' => '+966 50 000 0000',
            ],
            [
                'key' => 'email',
                'value' => 'info@example.com',
            ],
            [
                'key' => 'support_email',
                'value' => 'support@example.com',
            ],
            [
                'key' => 'address',
                'value' => 'الرياض، حي النخيل، شارع الملك فهد',
            ],
            [
                'key' => 'location',
                'value' => 'https://maps.google.com/?q=24.7136,46.6753',
            ],

            [
                'key' => 'footer_logo',
                'value' => 'assets/images/footer-logo.png',
            ],
            [
                'key' => 'login_background',
                'value' => 'assets/images/login-bg.jpg',
            ],

            // Social Media Links
            [
                'key' => 'facebook',
                'value' => 'https://facebook.com/example',
            ],
            [
                'key' => 'twitter',
                'value' => 'https://twitter.com/example',
            ],
            [
                'key' => 'instagram',
                'value' => 'https://instagram.com/example',
            ],
            [
                'key' => 'linkedin',
                'value' => 'https://linkedin.com/company/example',
            ],
            [
                'key' => 'youtube',
                'value' => 'https://youtube.com/@example',
            ],
            [
                'key' => 'tiktok',
                'value' => 'https://tiktok.com/@example',
            ],
            [
                'key' => 'snapchat',
                'value' => 'https://snapchat.com/add/example',
            ],
            [
                'key' => 'telegram',
                'value' => 'https://t.me/example',
            ],

            // Mobile Apps
            [
                'key' => 'app_store',
                'value' => 'https://apps.apple.com/app/example',
            ],
            [
                'key' => 'google_play',
                'value' => 'https://play.google.com/store/apps/details?id=com.example.app',
            ],
            [
                'key' => 'huawei_appgallery',
                'value' => 'https://appgallery.huawei.com/app/example',
            ],

            // SEO Settings
            [
                'key' => 'google_analytics',
                'value' => 'G-XXXXXXXXXX',
            ],
            [
                'key' => 'google_tag_manager',
                'value' => 'GTM-XXXXXXX',
            ],
            [
                'key' => 'facebook_pixel',
                'value' => '000000000000000',
            ],
            [
                'key' => 'google_search_console',
                'value' => 'verification_code_here',
            ],

            // Business Information
            [
                'key' => 'company_name',
                'value' => 'شركة تسوق المتحدة',
            ],
            [
                'key' => 'tax_number',
                'value' => '300000000000003',
            ],
            [
                'key' => 'commercial_registration',
                'value' => '1010000000',
            ],
            [
                'key' => 'working_hours',
                'value' => 'من 9 صباحاً إلى 5 مساءً (السبت - الخميس)',
            ],

            // System Settings
            [
                'key' => 'maintenance_mode',
                'value' => '0', // 0 = off, 1 = on
            ],
            [
                'key' => 'allow_registration',
                'value' => '1', // 0 = off, 1 = on
            ],
            [
                'key' => 'default_language',
                'value' => 'ar',
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Riyadh',
            ],
            [
                'key' => 'currency',
                'value' => 'SAR',
            ],
            [
                'key' => 'items_per_page',
                'value' => '10',
            ],

            // Firebase Settings
            [
                'key' => 'firebase_project_id',
                'value' => '',
            ],
            [
                'key' => 'firebase_api_key',
                'value' => '',
            ],
            [
                'key' => 'firebase_auth_domain',
                'value' => '',
            ],
            [
                'key' => 'firebase_storage_bucket',
                'value' => '',
            ],
            [
                'key' => 'firebase_messaging_sender_id',
                'value' => '',
            ],
            [
                'key' => 'firebase_app_id',
                'value' => '',
            ],
            [
                'key' => 'firebase_vapid_key',
                'value' => '',
            ],
            [
                'key' => 'firebase_service_account_json',
                'value' => '',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}
