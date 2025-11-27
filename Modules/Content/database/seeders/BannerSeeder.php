<?php

namespace Modules\Content\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Content\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::truncate();

        Banner::create([
            'link' => 'https://example.com/banner1',
            'is_active' => true,
        ]);

        Banner::create([
            'link' => 'https://example.com/banner2',
            'is_active' => false,
        ]);
    }
}
