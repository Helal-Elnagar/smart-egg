<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Packaging;

class PackagingSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['en' => 'Cartoon', 'ar' => 'كرتون'],
            ['en' => 'plate', 'ar' => 'طبق'],
            ['en' => 'piece', 'ar' => 'قطعة'],
            ['en' => 'bag', 'ar' => 'كيس'],
        ];

        foreach ($items as $name) {
            Packaging::query()->firstOrCreate([
                'name' => $name,
            ]);
        }
    }
}
