<?php

namespace Modules\Auction\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuctionOfferItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'auction_offer_id',
        'auction_item_id',
        'product_id',
        'variant_id',
        'quantity',
        'price',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(AuctionOffer::class, 'auction_offer_id');
    }

    public function auctionItem(): BelongsTo
    {
        return $this->belongsTo(AuctionItem::class, 'auction_item_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(\Modules\Product\Models\Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(\Modules\Product\Models\Variant::class);
    }
}
