<?php

namespace Modules\Auction\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Company\App\Models\Company;
use Modules\Supplier\App\Http\Resources\SupplierResource;

class AuctionOfferResource extends JsonResource
{
    public function toArray($request): array
    {
        $base = (float) ($this->price ?? 0.0);
        $shipping = 0.0;
        $shippingCompany = null;
        if ($this->shipping_company_id) {
            $shippingCompany = Company::find($this->shipping_company_id);
            if ($shippingCompany && $shippingCompany->type === Company::TYPE_SHIPPING) {
                $shipping = (float) $shippingCompany->fees;
            }
        }

        $purchaseFee = 0.0;
        $financialOps = 0.0;
        $commissionPercent = (float) setting('fees_auction_commission_percent', setting('fees_supplier_commission_percent', 0));
        $commissionAmount = round(($base * $commissionPercent) / 100, 2);
        $subtotalForOrg = $base + $shipping + $purchaseFee + $financialOps;
        $minOrder = (float) setting('fees_minimum_order', 0);
        $minAdjust = 0.0;
        if ($minOrder > 0 && $subtotalForOrg < $minOrder) {
            $minAdjust = round($minOrder - $subtotalForOrg, 2);
        }
        $vatPercent = (float) setting('fees_vat_percent', 15);
        $taxableAmount = $base + $purchaseFee + $financialOps + $minAdjust;
        $vatAmount = round(($taxableAmount * $vatPercent) / 100, 2);
        $totalDue = $subtotalForOrg + $minAdjust + $vatAmount;

        return [
            'id' => $this->id,
            'price' => (float) $this->price,
            'notes' => $this->notes,
            'status' => $this->status,
            'created_at' => optional($this->created_at)->toDateTimeString(),
            'supplier' => $this->whenLoaded('supplier', function () {
                return new SupplierResource($this->supplier);
            }),
            'shipping_company' => $shippingCompany ? [
                'id' => $shippingCompany->id,
                'name' => $shippingCompany->name,
                'fees' => (float) $shippingCompany->fees,
            ] : null,
            'costs' => [
                'delivery_duration_days' => (int) ($this->auction?->delivery_duration ?? 0),
                'subtotal_products' => $base,
                'fees_shipping' => $shipping,
                'vat_amount' => $vatAmount,
                'total_due' => $totalDue,
            ],
            'items' => 
              $this->items->map(function ($i) {
                    return [
                        'id' => $i->id,
                        'auction_item_id' => $i->auction_item_id,
                        'product_name' => $i->product->name ?? null,
                        'variant_name' => $i->variant?->name ? __($i->variant->name) : null,
                         'image_url' => $i->product?->image_url,

                        'quantity' => (int) $i->quantity,
                        'price' => $i->price !== null ? (float) $i->price / $i->quantity: null,
                    ];
                
            })
        ];
    }
}
