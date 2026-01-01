<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\App\Http\Resource\PaymentMethodResource;

class OrganizationAuctionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'created_at' => $this->created_at->format('Y-m-d - H:i'),
            'status' => $this->status->value,
             'payment_redirect_url' => $this->payment_redirect_url,
             'payment_type' => $this->payment_type,
            'status_label' => $this->status->label(),
            'payment_method' => $this->whenLoaded('paymentMethod', function () {
                return new PaymentMethodResource($this->paymentMethod);
            }),
        ];
    }
}
