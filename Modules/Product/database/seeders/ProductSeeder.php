<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Category\Models\Category;
use Modules\Product\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => ['en' => 'Modern Smartphone', 'ar' => 'هاتف ذكي حديث'],
                'description' => ['en' => 'Latest model with advanced features.', 'ar' => 'أحدث موديل بميزات متقدمة.'],
                'base_price' => 2500.00,
                'discount_percentage' => 15.00,
                'is_active' => true,
            ],
            [
                'name' => ['en' => 'Wireless Headphones', 'ar' => 'سماعات لاسلكية'],
                'description' => ['en' => 'Noise-cancelling over-ear headphones.', 'ar' => 'سماعات فوق الأذن بخاصية إلغاء الضوضاء.'],
                'base_price' => 550.50,
                'discount_percentage' => 20.00,
                'is_active' => true,
            ],
            [
                'name' => ['en' => 'Classic Leather Wallet', 'ar' => 'محفظة جلدية كلاسيكية'],
                'description' => ['en' => 'Genuine leather wallet with multiple compartments.', 'ar' => 'محفظة من الجلد الطبيعي مع عدة أقسام.'],
                'base_price' => 150.00,
                'discount_percentage' => 10.00,
                'is_active' => true,
            ],
            [
                'name' => ['en' => 'Running Shoes', 'ar' => 'أحذية جري'],
                'description' => ['en' => 'Lightweight and comfortable for daily runs.', 'ar' => 'خفيفة الوزن ومريحة للجري اليومي.'],
                'base_price' => 350.75,
                'discount_percentage' => 25.00,
                'is_active' => true,
            ],
            [
                'name' => ['en' => 'Organic Green Tea', 'ar' => 'شاي أخضر عضوي'],
                'description' => ['en' => 'Pack of 100 organic green tea bags.', 'ar' => 'عبوة تحتوي على 100 كيس شاي أخضر عضوي.'],
                'base_price' => 45.00,
                'discount_percentage' => 5.00,
                'is_active' => true,
            ],
            [
                'name' => ['en' => 'Smart Watch', 'ar' => 'ساعة ذكية'],
                'description' => ['en' => 'Tracks fitness, heart rate, and notifications.', 'ar' => 'تتبع اللياقة البدنية ومعدل ضربات القلب والإشعارات.'],
                'base_price' => 999.00,
                'discount_percentage' => 18.00,
                'is_active' => false, // Example of an inactive product
            ],
        ];

        // Get some categories to assign to products
        $categories = Category::whereNotNull('parent_id')->with('parent')->inRandomOrder()->get();

        if ($categories->isEmpty()) {
            $this->command->error('No child categories found. Please seed categories first.');

            return;
        }

        foreach ($products as $index => $productData) {
            $category = $categories->get($index % $categories->count());
            $productData['category_id'] = $category->id;
            $productData['parent_category_id'] = $category->parent_id;

            Product::create($productData);
        }

        $this->command->info('Created '.count($products).' static products.');
    }
}
