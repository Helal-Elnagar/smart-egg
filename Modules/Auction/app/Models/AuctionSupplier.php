<?php

namespace Modules\Auction\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Auction\Enums\AuctionStatus;

class AuctionSupplier extends Model
{
    use HasFactory;

    protected $table = 'auction_suppliers';

    protected $fillable = [
        'auction_id',
        'supplier_id',
        'supplier_type',
        'status',
        'closed_at',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'status' => AuctionStatus::class,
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
