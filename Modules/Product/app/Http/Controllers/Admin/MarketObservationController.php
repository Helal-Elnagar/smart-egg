<?php

namespace Modules\Product\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Product\Models\Product;
use Modules\Product\Models\Variant;

class MarketObservationController extends Controller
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
                // Get latest 2 records to compare
                $q->whereNull('supplier_id')->with(['priceHistory' => function($q2) {
                    $q2->latest()->take(2);
                }]);
            }]) 
            ->get();
            
        return view('product::market.observation', compact('products', 'variants', 'type'));
    }
}
