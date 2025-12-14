<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Unit;

class UnitsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['en' => 'very big', 'ar' => 'كبير جدًا'],
            ['en' => 'big', 'ar' => 'كبير'],
            ['en' => 'medium', 'ar' => 'متوسط'],
            ['en' => 'small', 'ar' => 'صغير'],
            ['en' => 'very small', 'ar' => 'صغير جدًا'],
            ['en' => 'Ton', 'ar' => 'طن'],
            ['en' => 'kilo', 'ar' => 'كيلو'],
            ['en' => 'gram', 'ar' => 'جرام'],
        ];

        foreach ($items as $index => $name) {
            $type = $index <= 4 ? 'egg' : 'other';

            Unit::query()->firstOrCreate(
                ['name' => $name],
                ['type' => $type]
            );
        }
    }
}
