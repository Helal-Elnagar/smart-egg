<?php

namespace Modules\Auction\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Address\Models\Address;
use Modules\Auction\Enums\AuctionStatus;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Auction extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'organization_id',
        'organization_type',
        'product_type',
        'payment_method_id',
        'address_id',
        'delivery_duration',
        'notes',
        'status',
        'closed_at',
    ];

    protected $casts = [
        'status' => AuctionStatus::class,
        'closed_at' => 'datetime',
        'delivery_duration' => 'integer',
    ];

    public function organization(): MorphTo
    {
        return $this->morphTo();
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(AuctionItem::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(AuctionOffer::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments');
    }
}
