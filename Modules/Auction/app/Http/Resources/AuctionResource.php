<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Address\App\Http\Resources\AddressResource;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Company\App\Http\Resources\CompanyResource;
use Modules\Dashboard\App\Http\Resources\BankResource;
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
            'payment_type' => $this->payment_type,
            'offer_acceptance_timeout' => (int) setting('auction_acceptance_timeout_hours', 48),
            'auction_offer_timeout_hours' => (int) setting('auction_offer_timeout_hours', 48),
            'created_at' => $this->created_at->format('Y-m-d - H:i'),
            'status_enum' => $this->status->value,
            'status_label' => $this->status->label(),
            'notes' => $this->notes,
            'payment_redirect_url' => $this->payment_redirect_url,
            'is_paid' => $this->is_paid,
            // 'can_accept_offer' => $this->canAcceptOffer(),
            'is_offer_accepted' => ! is_null($this->supplier_id),
            'is_paid_cancelled' => $this->isPaidCancelled(),
            'reason' => trim(($this->reason ? $this->reason->getTranslation('name', app()->getLocale()) : '').
                      ($this->reason && $this->reason_notes ? ' - ' : '').
                      ($this->reason_notes ?? '')) ?: null,

            'cost_details' => [
                'delivery_duration' => $this->delivery_duration,
                'items_total' => (float) ($this->total_amount - $this->fees_vat - $this->fees_shipping - $this->fees_purchase - $this->fees_financial_operations - $this->fees_minimum_adjustment),
                'fees_shipping' => $this->fees_shipping,
                'fees_vat' => $this->fees_vat,
                'total_amount' => $this->total_amount,
            ],
            // Relationships
            'items' => $this->whenLoaded('items', function () {
                return AuctionItemResource::collection($this->whenLoaded('items'));
            }),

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
            'shipping_company' => $this->whenLoaded('shippingCompany', function () {
                return new CompanyResource($this->shippingCompany);
            }),
            'insurance_company' => $this->whenLoaded('insuranceCompany', function () {
                return new CompanyResource($this->insuranceCompany);
            }),
            'address' => $this->whenLoaded('address', function () {
                return new AddressResource($this->address);
            }),
            'offers' => $this->whenLoaded('offers', function () {
                $offers = $this->offers;
                $acceptedOffer = $offers->firstWhere('status', 'accepted');

                if ($acceptedOffer) {
                    return AuctionOfferResource::collection(collect([$acceptedOffer]));
                }

                return AuctionOfferResource::collection($offers);

            }),
            'ratings' => $this->whenLoaded('ratings', function () {
                return $this->ratings->map(function ($rating) {
                    return [
                        'id' => $rating->id,
                        'rating' => $rating->rating,
                        'comment' => $rating->comment,
                        'type' => $rating->rated_type, // e.g. supplier, shipping_company
                        'label' => __($rating->rated_type),
                        'created_at' => $rating->created_at->format('Y-m-d H:i:s'),
                    ];
                });
            }),

            'attachments' => $this->getMedia('attachments')->map(function ($media) {
                return [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'name' => $media->file_name,
                    'type' => $media->mime_type,
                ];
            }),

            // Custom fields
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

        $currentIndex = array_search($this->status, $order, true);
        $currentIndex = is_int($currentIndex) ? $currentIndex : -1;

        return array_map(function (AuctionStatus $st, int $idx) use ($currentIndex) {
            return [
                'enum' => $st->value,
                'label' => $st->label(),
                'current' => $currentIndex >= 0 ? ($idx <= $currentIndex) : ($this->status === $st),
            ];
        }, $order, array_keys($order));
    }

    protected function canAcceptOffer(): bool
    {
        if ($this->supplier_id) {
            return false;
        }

        if ($this->status !== AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE) {
            return false;
        }

        if (! $this->relationLoaded('offers')) {
            $this->load('offers');
        }

        return $this->offers->contains(function ($offer) {
            return $offer->status === 'pending';
        });
    }

    protected function isPaidCancelled(): bool
    {
        if ($this->status !== AuctionStatus::CANCELLED) {
            return false;
        }

        if ($this->cancellation_status !== 'approved') {
            return false;
        }

        return ! empty($this->cancellation_previous_status);
    }
}
