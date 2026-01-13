<?php

namespace Modules\Auction\App\Repositories;

use App\Repositories\ModelRepositories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionItem;
use Modules\Product\Models\ProductVariant;

class AuctionRepository extends ModelRepositories
{
    public function __construct(public Auction $auction)
    {
        $this->model = $auction;
    }

    public function paginateByOrganization(Model $org, int $perPage = 10): LengthAwarePaginator
    {
        return $this->auction->where('organization_id', $org->getKey())
            ->where('organization_type', get_class($org))
            ->with(['items.product', 'items.variant', 'paymentMethod', 'bank', 'company', 'address', 'shippingCompany', 'insuranceCompany'])
            ->latest()
            ->paginate($perPage);
    }

    public function listByOrganization(Model $org, string $order = 'desc', ?string $search = null): \Illuminate\Database\Eloquent\Collection
    {
        return $this->auction->where('organization_id', $org->getKey())
            ->where('organization_type', get_class($org))
            ->when($search, function ($q) use ($search) {
                $q->where('id', 'like', "%$search%");
            })
            ->with(['items.product', 'items.variant', 'paymentMethod', 'bank', 'company', 'address', 'shippingCompany', 'insuranceCompany'])
            ->orderBy('created_at', $order)
            ->get();
    }

    public function findForOrganization(int $id, Model $org): ?Auction
    {
        return $this->auction->where('id', $id)
            ->where('organization_id', $org->getKey())
            ->where('organization_type', get_class($org))
            ->with(['items.product', 'items.variant', 'paymentMethod', 'bank', 'company', 'address', 'offers.supplier' , 'supplier', 'shippingCompany', 'insuranceCompany', 'ratings'])
            ->first();
    }

    public function paginateAvailableForSuppliers(int $perPage = 10): LengthAwarePaginator
    {
        return $this->auction->where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->with(['items.product', 'items.variant', 'paymentMethod', 'bank', 'company', 'organization.city'])
            ->latest()
            ->paginate($perPage);
    }

    public function addItems(Auction $auction, array $items): void
    {
        foreach ($items as $item) {
            $pv = ProductVariant::find($item['variant_id']);

            AuctionItem::create([
                'auction_id' => $auction->id,
                'product_id' => $pv?->product_id,
                'variant_id' => $pv?->variant_id,
                'quantity' => $item['quantity'],
            ]);
        }
    }
}
