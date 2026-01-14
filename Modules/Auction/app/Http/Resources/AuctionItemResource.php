<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Product\Models\ProductVariant;

class AuctionItemResource extends JsonResource
{
    public function toArray($request): array
    {
        $variantImage = ProductVariant::query()
            ->where('product_id', $this->product_id)
            ->where('variant_id', $this->variant_id)
            ->whereNull('supplier_id')
            ->orderByDesc('id')
            ->first()?->image;

        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'image_url' => $this->product?->image_url,
            'title' => $this->product?->name . ($this->variant ? ' - ' . __($this->variant->name): ''),
            'product_name' => $this->product?->name,
            'type' => __($this->product?->product_type),
            'variant_name' => __($this->variant?->name),
            'variant_type' => $this->variant?->type,
            'img' => $variantImage,
            'price' => $this->offerItems()->whereHas('offer', function ($q) {
                $q->where('status', 'accepted');
            })->value('price') ?? 0,
        ];
        
    }
}
