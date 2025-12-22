<?php

namespace Modules\Order\Observers;

use Modules\Order\Models\OrderItem;
use Modules\Product\Models\ProductVariant;

class OrderItemObserver
{
    /**
     * Handle the OrderItem "created" event.
     */
    public function created(OrderItem $orderItem): void
    {
        if ($orderItem->product_variant_id) {
            ProductVariant::where('id', $orderItem->product_variant_id)->increment('sold_quantity', $orderItem->quantity);
        }
    }
}
