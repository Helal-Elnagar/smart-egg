<?php

namespace Modules\Auction\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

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
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function supplier(): MorphTo
    {
        return $this->morphTo();
    }
}
