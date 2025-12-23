<?php

namespace Modules\Product\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
          
            'variant_name' => __($this->name),
            'units_per_package' => $this->units_per_package,
            'items_per_unit' => $this->items_per_unit,
            'price' => $this->price,
            'weight' => $this->weight,
            'total_price' => $this->total_price,
            'is_favorite' => $this->is_favorite,
        ];
    }
}
