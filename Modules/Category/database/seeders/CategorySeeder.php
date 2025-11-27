<?php

namespace Modules\Category\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Category\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => ['en' => 'Electronics', 'ar' => 'الإلكترونيات'],
                'children' => [
                    ['name' => ['en' => 'Smartphones', 'ar' => 'الهواتف الذكية']],
                    ['name' => ['en' => 'Laptops', 'ar' => 'أجهزة الكمبيوتر المحمولة']],
                    ['name' => ['en' => 'Cameras', 'ar' => 'الكاميرات']],
                    ['name' => ['en' => 'Headphones', 'ar' => 'سماعات الرأس']],
                ],
            ],
            [
                'name' => ['en' => 'Fashion', 'ar' => 'الأزياء'],
                'children' => [
                    ['name' => ['en' => 'Men\'s Clothing', 'ar' => 'ملابس رجالية']],
                    ['name' => ['en' => 'Women\'s Clothing', 'ar' => 'ملابس نسائية']],
                    ['name' => ['en' => 'Shoes', 'ar' => 'الأحذية']],
                    ['name' => ['en' => 'Watches', 'ar' => 'الساعات']],
                ],
            ],
            [
                'name' => ['en' => 'Home & Kitchen', 'ar' => 'المنزل والمطبخ'],
                'children' => [
                    ['name' => ['en' => 'Furniture', 'ar' => 'الأثاث']],
                    ['name' => ['en' => 'Cookware', 'ar' => 'أدوات الطبخ']],
                    ['name' => ['en' => 'Home Decor', 'ar' => 'ديكور المنزل']],
                ],
            ],
            [
                'name' => ['en' => 'Books', 'ar' => 'الكتب'],
                'children' => [
                    ['name' => ['en' => 'Fiction', 'ar' => 'الخيال']],
                    ['name' => ['en' => 'Non-Fiction', 'ar' => 'الواقعية']],
                    ['name' => ['en' => 'Science', 'ar' => 'العلوم']],
                ],
            ],
        ];

        // Truncate the table to start fresh
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($categories as $categoryData) {
            $parent = Category::create(['name' => $categoryData['name']]);

            foreach ($categoryData['children'] as $childData) {
                $parent->children()->create(['name' => $childData['name']]);
            }
        }
    }
}
