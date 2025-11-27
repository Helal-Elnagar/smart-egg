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
            'category_id' => $this->category_id,
            'category_name' => $this->category?->name,
            'parent_category_id' => $this->parent_category_id,
            'parent_category_name' => $this->parentCategory?->name,
            'quantity' => $this->quantity,
            'base_price' => $this->base_price,
            'discount_percentage' => $this->discount_percentage,
            'final_price' => round($this->base_price - ($this->base_price * ($this->discount_percentage / 100)), 2),
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
