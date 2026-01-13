<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuctionItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'quantity' => $this->quantity,
            'image_url' => $this->product?->image_url,
            'title' => $this->product?->name . ($this->variant ? ' - ' . __($this->variant->name): ''),
            'product_name' => $this->product?->name,
            'type' => __($this->product?->product_type),
            'variant_name' => __($this->variant?->name),
            'variant_type' => $this->variant?->type,
            'price' => $this->offerItems()->whereHas('offer', function ($q) {
                $q->where('status', 'accepted');
            })->value('price') ?? 0,
        ];
        
    }
}
