<?php

namespace Modules\Landing\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Landing\App\Models\LandingSetting;

class LandingSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Hero Section
            [
                'key' => 'hero_main_title',
                'value' => json_encode([
                    'ar' => 'كل اللي تحتاجه لمناسبتك ... في تطبيق واحد',
                    'en' => 'Everything you need for your event... in one app',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],
            [
                'key' => 'hero_second_title',
                'value' => json_encode([
                    'ar' => 'احجز أفضل مزودي خدمات الحفلات من ديكور , تصوير , ضيافة وتنظيم بكل سهولة وفي ثواني',
                    'en' => 'Book the best party service providers for decoration, photography, hospitality and organization easily and in seconds',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],

            // Features Section
            [
                'key' => 'features_section_title',
                'value' => json_encode([
                    'ar' => 'بعض المزايا الرائعة',
                    'en' => 'Some Amazing Features',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],
            [
                'key' => 'features_section_subtitle',
                'value' => json_encode([
                    'ar' => 'احجز أفضل مزودي خدمات الحفلات بكل سهولة في المملكة',
                    'en' => 'Book the best party service providers easily in the Kingdom',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],

            // Features Items
            [
                'key' => 'features_items',
                'value' => json_encode([
                    [
                        'icon' => 'fa-user-plus',
                        'title' => [
                            'ar' => 'تسجيل بسيط وسهل خلال ثواني',
                            'en' => 'Simple and easy registration in seconds',
                        ],
                    ],
                    [
                        'icon' => 'fa-filter',
                        'title' => [
                            'ar' => 'فلترة البحث حسب المدينة والتصنيف بسهولة',
                            'en' => 'Filter search by city and category easily',
                        ],
                    ],
                    [
                        'icon' => 'fa-file',
                        'title' => [
                            'ar' => 'بيانات تفصيلية لكل مقدم خدمة لسهولة أخذ القرار',
                            'en' => 'Detailed data for each service provider for easy decision making',
                        ],
                    ],
                    [
                        'icon' => 'fa-comments',
                        'title' => [
                            'ar' => 'المحادثة المباشرة مع مقدمي الخدمات',
                            'en' => 'Direct chat with service providers',
                        ],
                    ],
                    [
                        'icon' => 'fa-bell',
                        'title' => [
                            'ar' => 'إشعارات فورية لحالة حسابك , إشعاراتك وتقييماتك',
                            'en' => 'Instant notifications for your account status, notifications and ratings',
                        ],
                    ],
                    [
                        'icon' => 'fa-headset',
                        'title' => [
                            'ar' => 'دعم فني مباشر عبر التطبيق',
                            'en' => 'Direct technical support via the app',
                        ],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],

            // Stats/Items Section
            [
                'key' => 'stats_items',
                'value' => json_encode([
                    [
                        'icon' => 'fa-filter',
                        'title' => [
                            'ar' => 'أكثر من 500 مزود خدمة موثوق',
                            'en' => 'More than 500 trusted service providers',
                        ],
                    ],
                    [
                        'icon' => 'fa-circle-check',
                        'title' => [
                            'ar' => 'حجوزات سهلة وسريعة في أي وقت',
                            'en' => 'Easy and fast bookings anytime',
                        ],
                    ],
                    [
                        'icon' => 'fa-star',
                        'title' => [
                            'ar' => 'تقييمات ومراجعات حقيقية للعملاء',
                            'en' => 'Real customer ratings and reviews',
                        ],
                    ],
                    [
                        'icon' => 'fa-comments',
                        'title' => [
                            'ar' => 'محادثة مباشرة مع مقدمي الخدمات',
                            'en' => 'Direct chat with service providers',
                        ],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
            ],

            // Colors
            [
                'key' => 'primary_color',
                'value' => '#6366f1',
                'type' => 'color',
            ],
            [
                'key' => 'secondary_color',
                'value' => '#8b5cf6',
                'type' => 'color',
            ],
            [
                'key' => 'accent_color',
                'value' => '#ec4899',
                'type' => 'color',
            ],
            [
                'key' => 'text_color',
                'value' => '#1f2937',
                'type' => 'color',
            ],
            [
                'key' => 'background_color',
                'value' => '#ffffff',
                'type' => 'color',
            ],
        ];

        foreach ($settings as $setting) {
            LandingSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                ]
            );
        }

        $this->command->info('Landing settings seeded successfully!');
    }
}
