<?php

namespace Modules\Product\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductDetailsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->resource->getFirstMediaUrl('products') ?: asset('storage/images/default.png'),
            'product_type' => $this->product_type,
            'packaging' => $this->packaging->map(fn ($p) => $p->name),
            'units' => $this->units->map(fn ($u) => $u->name),
            'quantity' => $this->quantity,
            'base_price' => $this->base_price,
            'discount_percentage' => $this->discount_percentage,
            'final_price' => round($this->base_price - ($this->base_price * ($this->discount_percentage / 100)), 2),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
