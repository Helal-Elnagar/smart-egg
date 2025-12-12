<?php

namespace Modules\Cart\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'coupon_id' => $this->coupon_id,
            'subtotal' => (float) $this->subtotal,
            'discount' => (float) $this->discount,
            'vat_amount' => (float) $this->vat_amount,
            'wallet_deduction' => (float) ($this->wallet_deduction ?? 0),
            'total' => (float) $this->total,
            'items' => CartItemResource::collection($this->whenLoaded('cartItems')),
            'coupon' => $this->whenLoaded('coupon', function () {
                return [
                    'id' => $this->coupon->id,
                    'code' => $this->coupon->code,
                    'discount_amount' => (float) $this->coupon->discount_amount,
                    'discount_percent' => (float) $this->coupon->discount_percent,
                ];
            }),
            // 'created_at' => $this->created_at,
            // 'updated_at' => $this->updated_at,
        ];
    }
}
