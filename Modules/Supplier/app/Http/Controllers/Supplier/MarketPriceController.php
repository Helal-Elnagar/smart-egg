<?php

namespace Modules\Supplier\App\Http\Controllers\Supplier;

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
        $supplier = auth('supplier')->user();
        
        // Get all variants (columns) for this type
        $variants = Variant::where('type', $type)
            ->where('is_active', true)
            ->get();
            
        // Get all products (rows) for this type
        // Eager load ONLY the variants belonging to this supplier
        $products = Product::where('product_type', $type)
            ->where('is_active', true)
            ->with(['variants' => function($q) use ($supplier) {
                $q->where('supplier_id', $supplier->id);
            }])
            ->get();
            
        return view('supplier::website.market.index', compact('products', 'variants', 'type'));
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
        $supplier = auth('supplier')->user();
        $count = 0;

        foreach ($prices as $productId => $variantPrices) {
            foreach ($variantPrices as $variantId => $price) {
                // Find existing product variant BELONGING TO SUPPLIER
                $pv = ProductVariant::where('product_id', $productId)
                    ->where('variant_id', $variantId)
                    ->where('supplier_id', $supplier->id)
                    ->first();

                if ($pv) {
                    // Update price
                    if ($price !== null && $price !== '') {
                        $updateData = ['price' => $price];
                        
                        // Recalculate total_price if needed based on existing packaging logic
                        // Note: For suppliers, total_price logic might be complex (units * items * price?)
                        // In ProductPricingController:
                        // Egg: price is per carton (total_price?) -> validation says price is required.
                        // Meat: price is per unit?
                        
                        // Let's check how total_price is calculated in ProductPricingController
                        // In ProductPricingController::store:
                        // 'total_price' => $validated['price']
                        
                        // So for now, we set total_price = price.
                        // Ideally we should calculate based on weight/units if that's how it works, 
                        // but usually 'price' input is the unit price or total price depending on the context.
                        // The inputs in the view are labeled "SAR", implying the main price field.
                        
                        $updateData['total_price'] = $price;
                        
                        $pv->update($updateData);
                        $count++;
                    }
                }
                // We do NOT create new variants here because we need extra info (weight, units)
            }
        }

        // We can use session flash or similar if 'noty' helper is not available, 
        // but the admin controller used noty()->success(). I'll assume it's available.
        // If not, I'll fallback to standard session flash.
        if (function_exists('noty')) {
            noty()->success(__('Prices updated successfully for :count items', ['count' => $count]));
        } else {
            session()->flash('success', __('Prices updated successfully for :count items', ['count' => $count]));
        }

        return redirect()->route('supplier.market.prices', ['product_type' => $type]);
    }
}
