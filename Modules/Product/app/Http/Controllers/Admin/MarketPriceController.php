<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Product\Models\Product;
use Modules\Product\Models\Variant;
use Modules\Product\Models\ProductVariant;

class MarketPriceController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('product_type', 'egg');
        
        // Get all variants (columns) for this type
        $variants = Variant::where('type', $type)
            ->where('is_active', true)
            ->get();
            
        // Get all products (rows) for this type
        $products = Product::where('product_type', $type)
            ->where('is_active', true)
            ->with(['variants' => function($q) {
                $q->whereNull('supplier_id');
            }]) // Eager load pivot
            ->get();
            
        return view('product::market.index', compact('products', 'variants', 'type'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'prices' => 'array',
            'prices.*.*' => 'nullable|numeric|min:0', // product_id => variant_id => price
            'product_type' => 'required|in:egg,meat,organics',
        ]);

        $type = $data['product_type'];
        $prices = $data['prices'] ?? [];
        $count = 0;

        foreach ($prices as $productId => $variantPrices) {
            foreach ($variantPrices as $variantId => $price) {
                // Find existing product variant
                $pv = ProductVariant::where('product_id', $productId)
                    ->where('variant_id', $variantId)
                    ->whereNull('supplier_id')
                    ->first();

                if ($pv) {
                    // Update price
                    if ($price !== null && $price !== '') {
                        $updateData = ['price' => $price];
                        
                        // Recalculate total_price if needed
                        if ($type === 'meat' || $type === 'organics') {
                            $updateData['total_price'] = $price;
                        } elseif ($type === 'egg') {
                             $updateData['total_price'] = $price;
                        }
                        
                        $pv->update($updateData);
                        $count++;
                    }
                } else {
                    // Create new variant if price is provided
                    if ($price !== null && $price !== '') {
                        // We need defaults for required fields (units, weight) since they aren't in the matrix
                        // For now, we'll set safe defaults (0 or 1) and let user update details in product edit if needed
                        $defaults = [
                            'product_id' => $productId,
                            'variant_id' => $variantId,
                            'price' => $price,
                            'total_price' => $price,
                            'is_active' => true,
                            'is_available' => true,
                            'units_per_package' => 1, // Default
                            'items_per_unit' => 30,   // Default for eggs (30 per tray)
                            'weight' => 1,            // Default for meat/organics
                        ];

                        ProductVariant::create($defaults);
                        $count++;
                    }
                }
            }
        }

        noty()->success(__('Prices updated successfully for :count items', ['count' => $count]));

        return redirect()->route('product.market.prices', ['product_type' => $type]);
    }
}
