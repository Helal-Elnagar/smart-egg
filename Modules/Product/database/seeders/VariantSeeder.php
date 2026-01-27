<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Variant;

class VariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'egg' => ['XS', 'S', 'M', 'L1', 'L2', 'XL', 'XXL'],
            'meat' => ['Fresh', 'Frozen', 'Marinated'],
            'organics' => ['S', 'M', 'L'],
        ];

        foreach ($data as $type => $names) {
            foreach ($names as $name) {
                Variant::firstOrCreate(
                    ['type' => $type, 'name' => $name],
                    ['is_active' => true]
                );
            }

            // Variant::where('type', $type)
            //     ->whereNotIn('name', $names)
            //     ->delete();
        }
    }
}
