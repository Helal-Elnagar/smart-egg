<?php

namespace Modules\Product\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'name' => $this->product?->name,
            'variant_name' => __($this->variant?->name),
            'units_per_package' => $this->units_per_package,
            'items_per_unit' => $this->items_per_unit,
            'price' => $this->price,
            'weight' => $this->weight,
            'total_price' => $this->total_price,
            'img' => $this->getFirstMediaUrl('image') ?: ($this->product?->getFirstMediaUrl('products') ?: asset('storage/images/default.png')),
            'product_type' => $this->product?->product_type,
            'is_favorite' => $this->is_favorite,
        ];
    }
}
