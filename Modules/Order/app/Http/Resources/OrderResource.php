<?php

namespace Modules\Order\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Order\Enums\OrderStatus;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'status_label' => OrderStatus::tryFrom($this->status)?->label(),

            'total' => $this->total,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'items_count' => $this->resource->orderItems()->count(),
        ];
    }
}
