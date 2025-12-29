<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Supplier\App\Http\Resources\SupplierResource;

class AuctionOfferResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'price' => (float) $this->price,
            'notes' => $this->notes,
            'status' => $this->status,
            'created_at' => optional($this->created_at)->toDateTimeString(),
            'supplier' => $this->whenLoaded('supplier', function () {
                return new SupplierResource($this->supplier);
            }),
            'items' => 
              $this->items->map(function ($i) {
                    return [
                        'id' => $i->id,
                        'auction_item_id' => $i->auction_item_id,
                        'product_name' => $i->product->name ?? null,
                        'variant_name' => $i->variant?->name ? __($i->variant->name) : null,
                         'image_url' => $i->product?->image_url,

                        'quantity' => (int) $i->quantity,
                        'price' => $i->price !== null ? (float) $i->price : null,
                    ];
                
            })
        ];
    }
}
