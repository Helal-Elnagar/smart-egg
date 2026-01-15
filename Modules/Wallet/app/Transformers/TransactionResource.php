<?php

namespace Modules\Wallet\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Wallet\Enums\TransactionType;

class TransactionResource extends JsonResource
{
    public function toArray($request)
    {
        $orderId = data_get($this->meta, 'order_id') ?? data_get($this->meta, 'gateway_reference');

        $type = $this->type;
        if ($type === TransactionType::REFUND) {
            $typeValue = TransactionType::ADDED->value;
            $typeLabel = TransactionType::ADDED->label();
        } else {
            $typeValue = $type->value;
            $typeLabel = $type->label();
        }

        $receiptUrl = null;
        $receiptCount = 0;
        if ($this->resource && method_exists($this->resource, 'getMedia')) {
            $receipts = $this->resource->getMedia('receipts');
            $receiptCount = $receipts->count();
            if ($receiptCount > 0) {
                $receiptUrl = $receipts->first()->getFullUrl();
            }
        }

        return [
            'id' => $this->id,
            // 'user_id' => $this->user_id,
            // 'user_name' => $this->user?->name,
            'reference' => $this->reference,
            'type' => $typeValue,
            'type_label' => $typeLabel,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_color' => $this->status->color(),
            'amount' => number_format($this->amount, 2),
            'balance_before' => number_format($this->balance_before, 2),
            'balance_after' => number_format($this->balance_after, 2),
            'description' => $this->description,
            'payment_method_id' => $this->payment_method_id,
            'payment_method_name' => $this->paymentMethod?->name ?? data_get($this->meta, 'payment_method_name'),
            'payment_method_image_url' => $this->paymentMethod?->image_url,
            'order_number' => data_get($this->meta, 'order_number'),
            'order_id' => $orderId !== null ? (int) $orderId : null,
            'payment_date' => data_get($this->meta, 'payment_date'),
            'tax_amount' => data_get($this->meta, 'tax_amount', 0),
            'tax_percent' => data_get($this->meta, 'tax_percent', 0),
            'net_amount' => data_get($this->meta, 'net_amount', $this->amount),
            'iban' => data_get($this->meta, 'iban'),
            'bank_account_number' => data_get($this->meta, 'bank_account_number'),
            'bank_name' => data_get($this->meta, 'bank_name'),
            'beneficiary_name' => data_get($this->meta, 'beneficiary_name'),
            'branch_name' => data_get($this->meta, 'branch_name'),
            'receipt_count' => $receiptCount,
            'receipt_url' => $receiptUrl,
            // 'receipt_urls' => $receiptUrls,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
