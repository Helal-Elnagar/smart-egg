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
        ];
    }
}
