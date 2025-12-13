<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\Product\Models\Packaging;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductPrice;
use Modules\Product\Models\ProductPriceHistory;
use Modules\Product\Models\Unit;

class ProductPriceController extends Controller
{
    public function index($productId)
    {
        $product = Product::with(['prices.unit', 'prices.packaging'])->findOrFail($productId);
        $units = Unit::orderBy('id')->get(['id', 'name']);
        $packaging = Packaging::orderBy('id')->get(['id', 'name']);

        return view('product::prices.index', compact('product', 'units', 'packaging'));
    }

    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $data = $request->validate([
            'unit_id' => ['required', 'exists:units,id'],
            'packaging_id' => ['nullable', 'exists:packaging,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = isset($data['is_active']);
        $data['product_id'] = $product->id;

        ProductPrice::withoutEvents(function () use ($data) {
            DB::transaction(function () use ($data) {
                $where = Arr::only($data, ['product_id', 'unit_id', 'packaging_id']);
                $existing = ProductPrice::query()->where($where)->lockForUpdate()->first();

                if ($existing) {
                    $originalPrice = $existing->price;
                    $newPrice = (float) $data['price'];

                    if ((float) $originalPrice !== $newPrice) {
                        $existing->price = $newPrice;
                        $existing->is_active = (bool) $data['is_active'];
                        $existing->save();

                        ProductPriceHistory::query()->create([
                            'product_id' => $existing->product_id,
                            'unit_id' => $existing->unit_id,
                            'packaging_id' => $existing->packaging_id,
                            'price' => $newPrice,
                            'previous_price' => $originalPrice,
                            'changed_at' => now(),
                        ]);
                    }
                } else {
                    $created = ProductPrice::query()->create($where + [
                        'price' => (float) $data['price'],
                        'is_active' => (bool) $data['is_active'],
                    ]);

                    ProductPriceHistory::query()->create([
                        'product_id' => $created->product_id,
                        'unit_id' => $created->unit_id,
                        'packaging_id' => $created->packaging_id,
                        'price' => (float) $data['price'],
                        'previous_price' => null,
                        'changed_at' => now(),
                    ]);
                }
            });
        });

        noty()->success(__('Product Updated Successfully'));

        return to_route('product.products.prices.index', $product->id);
    }

    public function updateUnits(Request $request, $productId)
    {
        $product = Product::with('units')->findOrFail($productId);

        $data = $request->validate([
            'prices' => ['nullable', 'array'],
            'prices.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $prices = $data['prices'] ?? [];

        ProductPrice::withoutEvents(function () use ($product, $prices) {
            DB::transaction(function () use ($product, $prices) {
                foreach ($product->units as $unit) {
                    $value = Arr::get($prices, (string) $unit->id);
                    if ($value === null || $value === '') {
                        continue;
                    }

                    $where = [
                        'product_id' => $product->id,
                        'unit_id' => $unit->id,
                        'packaging_id' => null,
                    ];

                    $existing = ProductPrice::query()->where($where)->lockForUpdate()->first();
                    $newPrice = (float) $value;

                    if ($existing) {
                        $originalPrice = $existing->price;
                        if ((float) $originalPrice !== $newPrice) {
                            $existing->price = $newPrice;
                            $existing->is_active = true;
                            $existing->save();

                            ProductPriceHistory::query()->create([
                                'product_id' => $existing->product_id,
                                'unit_id' => $existing->unit_id,
                                'packaging_id' => $existing->packaging_id,
                                'price' => $newPrice,
                                'previous_price' => $originalPrice,
                                'changed_at' => now(),
                            ]);
                        }
                    } else {
                        $created = ProductPrice::query()->create($where + [
                            'price' => $newPrice,
                            'is_active' => true,
                        ]);

                        ProductPriceHistory::query()->create([
                            'product_id' => $created->product_id,
                            'unit_id' => $created->unit_id,
                            'packaging_id' => $created->packaging_id,
                            'price' => $newPrice,
                            'previous_price' => null,
                            'changed_at' => now(),
                        ]);
                    }
                }
            });
        });

        noty()->success(__('Product Updated Successfully'));

        return to_route('product.products.prices.index', $product->id);
    }
}
