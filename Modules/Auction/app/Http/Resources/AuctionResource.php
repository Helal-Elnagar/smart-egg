<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Address\App\Http\Resources\AddressResource;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Company\App\Http\Resources\CompanyResource;
use Modules\Dashboard\App\Http\Resources\BankResource;
use Modules\Organiztion\App\Http\Resources\OrganizationResource;
use Modules\Setting\App\Http\Resource\PaymentMethodResource;
use Modules\Supplier\App\Http\Resources\SupplierResource;

class AuctionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'organization_type' => $this->organization_type,
            'product_type' => $this->product_type,
            'payment_type' => $this->payment_type,
            'payment_method_id' => $this->payment_method_id,
            'bank_id' => $this->bank_id,
            'company_id' => $this->company_id,
            'address_id' => $this->address_id,
            'delivery_duration' => $this->delivery_duration,
            'notes' => $this->notes,
          
            'status' => $this->status,
            'supplier_id' => $this->supplier_id,
            'fees_shipping' => $this->fees_shipping,
            'fees_purchase' => $this->fees_purchase,
            'fees_financial_operations' => $this->fees_financial_operations,
            'fees_platform_commission' => $this->fees_platform_commission,
            'fees_minimum_adjustment' => $this->fees_minimum_adjustment,
            'total_amount' => $this->total_amount,
            'payment_driver' => $this->payment_driver,
            'gateway_order_id' => $this->gateway_order_id,
            'payment_redirect_url' => $this->payment_redirect_url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'closed_at' => $this->closed_at,
                'reason' => trim(($this->reason ? $this->reason->getTranslation('name', app()->getLocale()) : '') . 
                      ($this->reason && $this->reason_notes ? ' - ' : '') . 
                      ($this->reason_notes ?? '')) ?: null,
            // Relationships
            'items' => AuctionItemResource::collection($this->whenLoaded('items')),
           
            'supplier' => $this->whenLoaded('supplier', function () {
                return new SupplierResource($this->supplier);
            }),
            'payment_method' => $this->whenLoaded('paymentMethod', function () {
                return new PaymentMethodResource($this->paymentMethod);
            }),
            'bank' => $this->whenLoaded('bank', function () {
                return new BankResource($this->bank);
            }),
            'company' => $this->whenLoaded('company', function () {
                return new CompanyResource($this->company);
            }),
            'address' => $this->whenLoaded('address', function () {
                return new AddressResource($this->address);
            }),
            'offers' => AuctionOfferResource::collection($this->whenLoaded('offers')),
            
            'attachments' => $this->getMedia('attachments')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->file_name,
                    'type' => $media->mime_type,
                ];
            }),

            // Custom fields
            'status_enum' => $this->status->value,
            'status_label' => $this->status->label(),
            'statuses' => $this->buildStatusTimeline(),
        ];
    }

    protected function buildStatusTimeline(): array
    {
        $order = [
            AuctionStatus::WAITING_FOR_OFFERS,
            AuctionStatus::PROPSAL_SENT,
            AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE,
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
            AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE,
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
            AuctionStatus::WAITING_FOR_SUPPLIER_ACCEPTANCE,
            AuctionStatus::PAID_AND_PROCESSING,
            AuctionStatus::PROCESSED,
            AuctionStatus::SHIPPING,
            AuctionStatus::SHIPPED_AND_WAITING_DELIVERY,
            AuctionStatus::RECEIVED,
            AuctionStatus::CLOSED,
            AuctionStatus::CANCELLED,
        ];

        return array_map(function (AuctionStatus $st) {
            return [
                'enum' => $st->value,
                'label' => $st->label(),
                'current' => $this->status === $st,
            ];
        }, $order);
    }
}
