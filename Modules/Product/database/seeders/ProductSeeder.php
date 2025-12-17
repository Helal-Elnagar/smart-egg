<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Models\Variant;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Global Variants (Catalog)
        $this->seedVariants();

        $types = ['egg', 'meat', 'organics'];
        $totalCreated = 0;

        foreach ($types as $type) {
            for ($i = 1; $i <= 5; $i++) {
                $name = ucfirst($type).' Product #'.$i;

                $product = Product::query()->firstOrCreate(
                    ['name' => $name],
                    [
                        'description' => 'Seeded demo product for '.$type,
                        'product_type' => $type,
                        'is_active' => true,
                    ]
                );

                // Get catalog variants for this type
                $catalogVariants = Variant::where('type', $type)->get();

                // Attach some variants to this product
                if ($type === 'egg') {
                    // For eggs, use all sizes but random prices
                    foreach ($catalogVariants as $v) {
                        $price = mt_rand(10, 20); // Price per carton
                        ProductVariant::firstOrCreate(
                            ['product_id' => $product->id, 'variant_id' => $v->id],
                            [
                                'units_per_package' => 12, // Trays per carton
                                'items_per_unit' => 30, // Eggs per tray
                                'price' => $price,
                                'total_price' => $price, // Egg total price is same as price per carton
                                'is_active' => true,
                                'is_available' => true,
                            ]
                        );
                    }
                } elseif ($type === 'meat') {
                    // Randomly pick 2 meat types
                    foreach ($catalogVariants->random(2) as $v) {
                        $pricePerKg = mt_rand(20, 50);
                        $weight = mt_rand(10, 20); // Carton Weight
                        ProductVariant::firstOrCreate(
                            ['product_id' => $product->id, 'variant_id' => $v->id],
                            [
                                'weight' => $weight,
                                'units_per_package' => mt_rand(5, 10), // Trays/Bags
                                'price' => $pricePerKg,
                                'total_price' => $weight * $pricePerKg,
                                'is_active' => true,
                                'is_available' => true,
                            ]
                        );
                    }
                } elseif ($type === 'organics') {
                    // Randomly pick 2 feed types
                    foreach ($catalogVariants->random(2) as $v) {
                        $pricePerKg = mt_rand(5, 15);
                        $weight = 50; // Bag Weight
                        ProductVariant::firstOrCreate(
                            ['product_id' => $product->id, 'variant_id' => $v->id],
                            [
                                'weight' => $weight,
                                'price' => $pricePerKg,
                                'total_price' => $weight * $pricePerKg,
                                'is_active' => true,
                                'is_available' => true,
                            ]
                        );
                    }
                }

                $totalCreated++;
            }
        }

        $this->command?->info('Seeded '.$totalCreated.' products with variants.');
    }

    private function seedVariants()
    {
        $data = [
            'egg' => ['XS', 'S', 'M', 'L1', 'L2', 'XL', 'XXL'],
            'meat' => ['Fresh', 'Frozen', 'Marinated'],
            'organics' => ['Feed Bag'],
        ];

        foreach ($data as $type => $names) {
            foreach ($names as $name) {
                Variant::firstOrCreate(
                    ['type' => $type, 'name' => $name],
                    ['is_active' => true]
                );
            }
        }
    }
}
