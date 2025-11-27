<?php

namespace Modules\Order\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailsResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'order_number' => $this->order_number,
            'user'         => [
                'id'    => $this->user->id,
                'name'  => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
            // 'delivery'     => $this->delivery ? [
            //     'id'   => $this->delivery->id,
            //     'name' => $this->delivery->name,
            // ] : null,
            'coupon'       => $this->coupon ? [
                'id'    => $this->coupon->id,
                'code'  => $this->coupon->code,
                // 'value' => $this->coupon->value,
            ] : null,
            'reason'       => $this->reason ? [
                'id'    => $this->reason->id,
                'notes' => $this->reason_notes,
            ] : null,
            'payment_method' => $this->paymentMethod ? [
                'id'   => $this->paymentMethod->id,
                'name' => $this->paymentMethod->name,
            ] : null,
            'status'       => $this->status,
            'subtotal'     => $this->subtotal,
            'vat_amount'   => $this->vat_amount,
            'discount'     => $this->discount,
            'total'        => $this->total,
            'paid_at'      => $this->paid_at?->format('Y-m-d H:i:s'),
            'items'        => $this->resource->orderItems->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'product_id' => $item->product->id ?? null,
                    'name'       => $item->product->name ?? null,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                    'total'      => $item->total,
                ];
            }),
            'created_at'   => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'   => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
