<?php

namespace Modules\Auction\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Address\Models\Address;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Dashboard\Models\Reason;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Auction extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, Searchable, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'organization_type',
        'product_type',
        'payment_type',
        'supplier_id',
        'payment_method_id',
        'bank_id',
        'company_id',
        'address_id',
        'delivery_duration',
        'notes',
        'reason_id',
        'reason_notes',
        'cancellation_status',
        'cancellation_previous_status',
        'fees_shipping',
        'fees_purchase',
        'fees_financial_operations',
        'fees_platform_commission',
        'fees_minimum_adjustment',
        'fees_vat',
        'total_amount',
        'status',
        'closed_at',
        'payment_driver',
        'gateway_order_id',
        'payment_token',
        'payment_redirect_url',
        'shipping_company_id',
        'insurance_company_id',
        'is_paid'
    ];

    protected $casts = [
        'status' => AuctionStatus::class,
        'product_type' => 'array',
        'closed_at' => 'datetime',
        'delivery_duration' => 'integer',
        'fees_shipping' => 'decimal:2',
        'fees_purchase' => 'decimal:2',
        'fees_financial_operations' => 'decimal:2',
        'fees_platform_commission' => 'decimal:2',
        'fees_minimum_adjustment' => 'decimal:2',
        'fees_vat' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    protected array $searchableFields = ['product_type', 'notes', 'status'];

    protected array $sortableColumns = ['id', 'status', 'total_amount', 'created_at'];

    protected string $searchDateField = 'created_at';

    public function organization(): MorphTo
    {
        return $this->morphTo();
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(\Modules\Dashboard\Models\Bank::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(\Modules\Company\App\Models\Company::class);
    }

    public function shippingCompany(): BelongsTo
    {
        return $this->belongsTo(\Modules\Company\App\Models\Company::class, 'shipping_company_id');
    }

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(\Modules\Company\App\Models\Company::class, 'insurance_company_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(AuctionItem::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(AuctionOffer::class);
    }

    public function supplierAuctions(): HasMany
    {
        return $this->hasMany(\Modules\Auction\Models\AuctionSupplier::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(\Modules\Supplier\App\Models\Supplier::class)->withTrashed();
    }
    
    public function reason(): BelongsTo
    {
        return $this->belongsTo(Reason::class, 'reason_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(AuctionRating::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments');
    }

    public function scopeAvailableForSupplier($query, $supplier): void
    {
        $supplierId = is_object($supplier) ? (int) $supplier->getKey() : (int) $supplier;
        $query->whereRaw("
            NOT EXISTS (
                SELECT 1 FROM auction_items ai
                WHERE ai.auction_id = auctions.id
                  AND NOT EXISTS (
                     SELECT 1 FROM product_variants pv
                     WHERE pv.product_id = ai.product_id
                       AND pv.variant_id = ai.variant_id
                       AND pv.supplier_id = ?
                       AND pv.is_active = 1
                       AND pv.is_available = 1
                  )
            )
        ", [$supplierId]);
    }
}
