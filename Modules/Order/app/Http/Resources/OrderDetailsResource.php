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
            'id' => $this->id,
            'order_number' => $this->order_number,
            'payment_redirect_url' => $this->payment_redirect_url,

            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->full_name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
            'delivery_address' => $this->address ? [
                'id' => $this->address->id,
                'name' => $this->address->name,
                'receiver_name' => $this->address->receiver_name,
                'phone' => $this->address->phone,
                'lat' => $this->address->lat,
                'lang' => $this->address->lang,
                'description' => $this->address->description,
            ] : null,
          
            'coupon' => $this->coupon ? [
                'id' => $this->coupon->id,
                'code' => $this->coupon->code,
                // 'value' => $this->coupon->value,
            ] : null,
            'reason' => trim(($this->reason ? $this->reason->getTranslation('name', app()->getLocale()) : '') . 
                      ($this->reason && $this->reason_notes ? ' - ' : '') . 
                      ($this->reason_notes ?? '')) ?: null,
            'payment_method' => $this->paymentMethod ? [
                'id' => $this->paymentMethod->id,
                'name' => $this->paymentMethod->name,
            ] : null,
            'rating' => $this->rate ? [
                'rate' => (int) $this->rate->rate,
                'notes' => $this->rate->notes,
                'created_at' => $this->rate->created_at->format('Y-m-d H:i:s'),
            ] : null,
            'status' => $this->status,
            'status_label' => OrderStatus::tryFrom($this->status)?->label(),
            'payment_status' => $this->paid_at ? 'complete' : 'pending',
            'subtotal' => (float) $this->subtotal,
            'discount' => (float) $this->discount,
            'subtotal_after_discount' => (float) ($this->subtotal - $this->discount),
            'delivery_fee' => (float) ($this->shipping_price ?? 0.0),
            'vat_amount' => (float) $this->vat_amount,
            'total_after_vat' => (float) ($this->subtotal - $this->discount + $this->vat_amount),
            'wallet_deduction' => (float) $this->wallet_deduction,
            'total_due' => (float) (setting('fees_minimum_order', 0)),
            'total' => (float) $this->total, // Keeping original field for backward compatibility
            'paid_at' => $this->paid_at?->format('Y-m-d H:i:s'),
            'status_history' => $this->statusHistory
                ->sortBy('created_at')
                ->unique('status')
                ->values()
                ->map(function ($history) {
                    return [
                        'status' => $history->status,
                        'label' => OrderStatus::tryFrom($history->status)?->label() ?? $history->status,
                        'created_at' => $history->created_at->format('Y-m-d H:i:s'),
                        'is_current' => $this->statusHistory->contains('status', $history->status),
                    ];
                }),
            'items' => $this->resource->orderItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product->id ?? null,
                    'name' => $item->product->name ?? null,
                    'image' => $item->product?->image,
                    'variant_name' => $item->productVariant?->variant?->name ? __($item->productVariant->variant->name) : null,
                    'units_per_package' => $item->productVariant?->units_per_package,
                    'quantity' => $item->quantity,
                    'price' => (float) $item->price,
                    'total' => (float) $item->total,
                ];
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}
