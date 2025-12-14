<?php

namespace Modules\Product\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductPrice;
use Modules\Product\Models\ProductPriceHistory;
use Modules\Product\Models\Unit;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eggUnits = Unit::query()->where('type', 'egg')->orderBy('id')->get(['id', 'name']);
        $otherUnits = Unit::query()->where('type', 'other')->orderBy('id')->get(['id', 'name']);

        $types = ['egg', 'meat', 'organics'];
        $totalCreated = 0;

        foreach ($types as $type) {
            for ($i = 1; $i <= 10; $i++) {
                $name = ucfirst($type).' Product #'.$i;

                $product = Product::query()->firstOrCreate(
                    ['name' => $name],
                    [
                        'description' => 'Seeded demo product for '.$type,
                        'product_type' => $type,
                        'is_active' => true,
                    ]
                );

                $units = $type === 'egg' ? $eggUnits : $otherUnits;
                $product->units()->syncWithoutDetaching($units->pluck('id')->all());

                foreach ($units as $unit) {
                    // Generate a 7-day price series with small random changes
                    $startPrice = $this->startPriceForType($type);
                    $series = [];
                    $prev = null;
                    for ($d = 6; $d >= 0; $d--) {
                        $date = Carbon::now()->subDays($d)->startOfDay();
                        $delta = $this->deltaForType($type, $startPrice);
                        $current = max(0.5, ($prev ?? $startPrice) + $delta);
                        $series[] = [
                            'date' => $date,
                            'price' => (float) number_format($current, 2, '.', ''),
                            'previous_price' => $prev,
                        ];
                        $prev = $current;
                    }

                    // Persist the final price on the ProductPrice without triggering events
                    $final = end($series);
                    ProductPrice::withoutEvents(function () use ($product, $unit, $final) {
                        ProductPrice::query()->updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'unit_id' => $unit->id,
                                'packaging_id' => null,
                            ],
                            [
                                'price' => (float) $final['price'],
                                'is_active' => true,
                            ]
                        );
                    });

                    // Write the simulated history explicitly
                    foreach ($series as $point) {
                        ProductPriceHistory::query()->create([
                            'product_id' => $product->id,
                            'unit_id' => $unit->id,
                            'packaging_id' => null,
                            'price' => (float) $point['price'],
                            'previous_price' => $point['previous_price'],
                            'changed_at' => $point['date'],
                        ]);
                    }
                }

                $totalCreated++;
            }
        }

        $this->command?->info('Seeded '.$totalCreated.' products with prices and histories.');
    }

    protected function basePriceForType(string $type): float
    {
        return match ($type) {
            'egg' => 15.0,
            'meat' => 75.0,
            'organics' => 120.0,
            default => 50.0,
        };
    }

    protected function startPriceForType(string $type): float
    {
        return match ($type) {
            'egg' => 10.0,
            'meat' => 60.0,
            'organics' => 100.0,
            default => 50.0,
        };
    }

    protected function deltaForType(string $type, float $base): float
    {
        // Random change between -8% and +8% of base for eggs, wider for others
        $percent = match ($type) {
            'egg' => mt_rand(-8, 8) / 100,
            'meat' => mt_rand(-10, 10) / 100,
            'organics' => mt_rand(-12, 12) / 100,
            default => mt_rand(-10, 10) / 100,
        };

        return round($base * $percent, 2);
    }
}
