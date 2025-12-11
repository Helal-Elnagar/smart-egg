<?php

namespace Modules\Product\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\Product\Models\Product;
use Modules\Product\Models\ProductPriceHistory;
use Modules\Product\Models\Unit;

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

        $histories = ProductPriceHistory::query()
            ->whereNull('packaging_id')
            ->whereIn('product_id', $productIds)
            ->whereIn('unit_id', $unitIds)
            ->orderBy('changed_at')
            ->get(['product_id', 'unit_id', 'price', 'previous_price', 'changed_at']);

        $seriesMap = $histories
            ->groupBy(fn ($h) => $h->product_id.'-'.$h->unit_id)
            ->map(function ($items) {
                $byDay = [];
                foreach ($items as $h) {
                    $day = Carbon::parse($h->changed_at)->toDateString();
                    $byDay[$day] = $h; // last change of the day wins
                }
                ksort($byDay);

                $series = [];
                $prev = null;
                foreach ($byDay as $day => $h) {
                    $direction = 'flat';
                    if ($prev !== null) {
                        $direction = ((float) $h->price > (float) $prev->price) ? 'up' : (((float) $h->price < (float) $prev->price) ? 'down' : 'flat');
                    } elseif ($h->previous_price !== null) {
                        $direction = ((float) $h->price > (float) $h->previous_price) ? 'up' : (((float) $h->price < (float) $h->previous_price) ? 'down' : 'flat');
                    }
                    $series[] = [
                        'date' => $day,
                        'price' => (float) $h->price,
                        'direction' => $direction,
                    ];
                    $prev = $h;
                }

                return collect($series)->values();
            });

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
}
