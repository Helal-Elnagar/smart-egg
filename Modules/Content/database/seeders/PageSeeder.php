<?php

namespace Modules\Content\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Content\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::truncate();

        Page::create([
            'slug' => 'policy',
            'title' => [
                'en' => 'Privacy Policy',
                'ar' => 'سياسة الخصوصية',
            ],
            'content' => [
                'en' => 'This is the privacy policy.',
                'ar' => 'هذه هي سياسة الخصوصية.',
            ],
        ]);

        Page::create([
            'slug' => 'terms',
            'title' => [
                'en' => 'Terms and Conditions',
                'ar' => 'الشروط والأحكام',
            ],
            'content' => [
                'en' => 'These are the terms and conditions.',
                'ar' => 'هذه هي الشروط والأحكام.',
            ],
        ]);

          Page::create([
            'slug' => 'about-us',
            'title' => [
                'en' => 'about us',
                'ar' => 'عن التطبيق',
            ],
            'content' => [
                'en' => 'These are the terms and conditions.',
                'ar' => 'هذه هي الشروط والأحكام.',
            ],
        ]);
    }
}
