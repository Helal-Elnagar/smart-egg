<?php

namespace Modules\Product\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\Product\Models\Product;
use Modules\Product\Models\Unit;
use Modules\Product\Models\ProductVariant;
use Modules\Product\Models\Variant;

class MarketController extends Controller
{
    public function pricesTable(Request $request)
    {
        $data = $request->validate([
            'product_type' => ['nullable', 'in:egg,meat,organics'],
        ]);

        $unitType = $data['product_type'] === 'egg' ? 'egg' : ($data['product_type'] ? 'other' : null);
        $units = Unit::query()
            ->when($unitType, fn ($q) => $q->where('type', $unitType))
            ->orderBy('id')
            ->get(['id', 'name', 'type']);

        $unitIds = $units->pluck('id')->all();

        $products = Product::query()
            ->when($data['product_type'] ?? null, fn ($q, $type) => $q->where('product_type', $type))
            ->orderBy('name')
            ->with(['prices' => function ($q) use ($unitIds) {
                $q->whereNull('packaging_id')->whereIn('unit_id', $unitIds);
            }])
            ->get(['id', 'name', 'product_type']);

        $productIds = $products->pluck('id')->all();

        // NOTE: Legacy implementation for table view expected a different schema (units & history).
        // If ProductPriceHistory/Unit-based tracking is not available, you may adapt this endpoint later.
        $histories = collect();

        $seriesMap = collect();

        $columns = $units->map(fn ($u) => ['id' => $u->id, 'label' => $u->name]);
        $rows = $products->map(function ($p) use ($units, $seriesMap) {
            $cells = [];
            foreach ($units as $u) {
                $price = $p->prices->firstWhere('unit_id', $u->id);
                $series = $seriesMap->get($p->id.'-'.$u->id) ?? collect();
                $latest = $series->last();
                $direction = $latest['direction'] ?? 'flat';
                $cells[] = [
                    'unit_id' => $u->id,
                    'price' => $price?->price,
                    'changed_at' => $latest['date'] ?? null,
                    'direction' => $direction,
                    'series' => $series,
                ];
            }

            return [
                'product_id' => $p->id,
                'product_name' => $p->name,
                'cells' => $cells,
            ];
        });

        return Responder::success([
            'columns' => $columns,
            'rows' => $rows,
        ], __('apis.success'));
    }

    public function pricesCards(Request $request)
    {
        $data = $request->validate([
            'product_type' => ['nullable', 'in:egg,meat,organics'],
        ]);

        $products = Product::query()
            ->when($data['product_type'] ?? null, fn ($q, $type) => $q->where('product_type', $type))
            ->where('is_active', true)
            ->with(['variants' => function ($q) {
                $q->where('is_active', true)
                  ->where('is_available', true)
                  ->with(['variant', 'priceHistory' => function ($h) {
                      $h->orderByDesc('created_at')->limit(2);
                  }]);
            }])
            ->orderBy('name')
            ->get(['id', 'name']);

        $items = $products->map(function ($p) {
            $variants = $p->variants->map(function ($pv) {
                $history = $pv->priceHistory->values();
                $current = $history[0]->price ?? $pv->price;
                $prev = $history[1]->price ?? null;

                $direction = 'flat';
                if ($prev !== null) {
                    $direction = ((float) $current > (float) $prev) ? 'up' : (((float) $current < (float) $prev) ? 'down' : 'flat');
                }

                return [
                    'variant_id' => $pv->variant_id,
                    'variant_name' => $pv->variant?->name,
                    'price' => $pv->price !== null ? (float) $pv->price : ($current !== null ? (float) $current : null),
                    'direction' => $direction,
                ];
            })->values();

            return [
                'product_id' => $p->id,
                'product_name' => $p->name,
                'variants' => $variants,
            ];
        })->values();

        return Responder::success([
            'items' => $items,
        ], __('apis.success'));
    }
}
