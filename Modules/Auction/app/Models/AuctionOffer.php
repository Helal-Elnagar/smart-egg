<?php

namespace Modules\Auction\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuctionOffer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'auction_id',
        'supplier_id',
        'supplier_type',
        'price',
        'notes',
        'status',
        'shipping_company_id',
        'insurance_company_id',
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function supplier(): MorphTo
    {
        return $this->morphTo();
    }

    public function items()
    {
        return $this->hasMany(AuctionOfferItem::class, 'auction_offer_id')->with(['product', 'variant']);
    }
}
