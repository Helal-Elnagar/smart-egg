<?php

namespace Modules\Product\Observers;

use Modules\Product\Models\PriceHistory;
use Modules\Product\Models\ProductVariant;

class ProductVariantObserver
{
    /**
     * Handle the ProductVariant "created" event.
     */
    public function created(ProductVariant $productVariant): void
    {
        PriceHistory::create([
            'product_variant_id' => $productVariant->id,
            'price' => $productVariant->price,
        ]);
    }

    /**
     * Handle the ProductVariant "updated" event.
     */
    public function updated(ProductVariant $productVariant): void
    {
        if ($productVariant->isDirty('price')) {
            PriceHistory::create([
                'product_variant_id' => $productVariant->id,
                'price' => $productVariant->price,
            ]);
        }
    }
}
