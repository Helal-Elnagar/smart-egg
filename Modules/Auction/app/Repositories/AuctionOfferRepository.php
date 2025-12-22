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
}
