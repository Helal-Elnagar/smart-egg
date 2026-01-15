<?php

namespace Modules\Auction\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuctionRating extends Model
{
    use HasFactory;

    protected $fillable = [
        'auction_id',
        'rater_type',
        'rater_id',
        'rated_type',
        'rated_target_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
        'rated_target_id' => 'integer',
    ];

    // The rating types
    const TYPE_SUPPLIER = 'supplier';

    const TYPE_SHIPPING_COMPANY = 'shipping_company';

    const TYPE_INSURANCE_COMPANY = 'insurance_company';

    const TYPE_PLATFORM = 'platform';

    const TYPE_CUSTOMER_SERVICE = 'customer_service';

    const TYPE_SERVICES = 'services';

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function rater(): MorphTo
    {
        return $this->morphTo();
    }
}
