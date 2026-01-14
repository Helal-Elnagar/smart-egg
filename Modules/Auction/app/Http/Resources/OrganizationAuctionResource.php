<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\App\Http\Resource\PaymentMethodResource;
use Modules\Company\App\Http\Resources\CompanyResource;
use Modules\Dashboard\App\Http\Resources\BankResource;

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
            'cancellation_status' => $this->cancellation_status,
            'cancellation_previous_status' => $this->cancellation_previous_status,
            'reason' => trim(
                ($this->reason ? $this->reason->getTranslation('name', app()->getLocale()) : '') .
                ($this->reason && $this->reason_notes ? ' - ' : '') .
                ($this->reason_notes ?? '')
            ) ?: null,
            'payment_method' => $this->whenLoaded('paymentMethod', function () {
                return new PaymentMethodResource($this->paymentMethod);
            }),
            'bank' => $this->whenLoaded('bank', function () {
                return new BankResource($this->bank);
            }),
            'company' => $this->whenLoaded('company', function () {
                return new CompanyResource($this->company);
            }),
        ];
    }
}
