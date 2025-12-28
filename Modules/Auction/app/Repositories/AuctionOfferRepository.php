<?php

namespace Modules\Auction\App\Repositories;

use Modules\Auction\Models\AuctionOffer;

class AuctionOfferRepository
{
    public function __construct(public AuctionOffer $offer) {}

    public function getSupplierOffer(int $auctionId, int $supplierId, string $supplierType): ?AuctionOffer
    {
        return $this->offer->where('auction_id', $auctionId)
            ->where('supplier_id', $supplierId)
            ->where('supplier_type', $supplierType)
            ->first();
    }

    public function find(int $id): ?AuctionOffer
    {
        return $this->offer->find($id);
    }

    public function accept(AuctionOffer $offer): bool
    {
        return $offer->update(['status' => 'accepted']);
    }
}
