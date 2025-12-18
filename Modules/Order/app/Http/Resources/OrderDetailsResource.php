<?php

namespace Modules\Order\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Order\Enums\OrderStatus;

class OrderDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'order_number' => $this->order_number,
            'payment_redirect_url' => $this->payment_redirect_url,

            'user'         => [
                'id'    => $this->user->id,
                'name'  => $this->user->full_name,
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
                'label' => $this->reason->getTranslation('name', app()->getLocale()),
            ] : null,
            'reason_notes' => $this->reason_notes,
            'payment_method' => $this->paymentMethod ? [
                'id'   => $this->paymentMethod->id,
                'name' => $this->paymentMethod->name,
            ] : null,
            'status'       => $this->status,
            'status_label' => OrderStatus::tryFrom($this->status)?->label(),
            'subtotal'     => (float) $this->subtotal,
            'discount'     => (float) $this->discount,
            'subtotal_after_discount' => (float) ($this->subtotal - $this->discount),
            'delivery_fee' => 0.0, // TODO: Implement delivery fee logic
            'vat_amount'   => (float) $this->vat_amount,
            'total_after_vat' => (float) ($this->subtotal - $this->discount + $this->vat_amount),
            'wallet_deduction' => (float) $this->wallet_deduction,
            'total_due'    => (float) $this->total,
            'total'        => (float) $this->total, // Keeping original field for backward compatibility
            'paid_at'      => $this->paid_at?->format('Y-m-d H:i:s'),
            'status_history' => $this->statusHistory->map(function ($history) {
                return [
                    'status' => $history->status,
                    'label' => OrderStatus::tryFrom($history->status)?->label() ?? $history->status,
                    'created_at' => $history->created_at->format('Y-m-d H:i:s'),
                    'is_current' => $history->status === $this->status && $history->id === $this->statusHistory->first()->id,
                ];
            }),
            'items'        => $this->resource->orderItems->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'product_id' => $item->product->id ?? null,
                    'name'       => $item->product->name ?? null,
                    'image'      => $item->product?->image,
                    'variant_name' => $item->productVariant?->variant?->name,
                    'units_per_package' => $item->productVariant?->units_per_package,
                    'quantity'   => $item->quantity,
                    'price'      => (float) $item->price,
                    'total'      => (float) $item->total,
                ];
            }),
            'created_at'   => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at'   => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
