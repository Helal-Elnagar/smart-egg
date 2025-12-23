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
            'delivery_fee' => (float) ($this->delivery_fee ?? 0),
            'total' => (float) $this->total,
            'count' => (int) $this->cartItems->sum('quantity'),
            'items' => CartItemResource::collection($this->whenLoaded('cartItems')),
            'coupon' => $this->whenLoaded('coupon', function () {
                return [
                    'id' => $this->coupon->id,
                    'code' => $this->coupon->code,
                    'discount_amount' => (float) $this->coupon->discount_amount,
                    'discount_percent' => (float) $this->coupon->discount_percent,
                ];
            }),
            'default_address' => $this->whenLoaded('user', function () {
                $defaultAddress = $this->user->addresses->where('is_default', true)->first() ?? $this->user->addresses->first();

                return $defaultAddress ? [
                    'id' => $defaultAddress->id,
                    'name' => $defaultAddress->name,
                    'receiver_name' => $defaultAddress->receiver_name,
                    'phone' => $defaultAddress->phone,
                    'is_default' => (bool) $defaultAddress->is_default,
                ] : null;
            }),
        ];
    }
}
