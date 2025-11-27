<?php

namespace Modules\Wallet\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            // 'user_id' => $this->user_id,
            // 'user_name' => $this->user?->name,
            'reference' => $this->reference,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'amount' => number_format($this->amount, 2),
            'balance_before' => number_format($this->balance_before, 2),
            'balance_after' => number_format($this->balance_after, 2),
            'description' => $this->description,
        ];
    }
}
