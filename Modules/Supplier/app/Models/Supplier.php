<?php

namespace Modules\Supplier\App\Models;

use App\Traits\HasAutoMedia;
use App\Traits\HasOtp;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Modules\Address\Models\Address;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Supplier extends Authenticatable implements HasMedia
{
    use HasApiTokens, HasAutoMedia, HasFactory, HasOtp, Notifiable, Searchable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'account_type',
        'product_types',
        'commercial_registration_number',
        'commercial_issue_date',
        'commercial_expiry_date',

        'tax_number',
        'municipality_license_number',
        'municipality_issue_date',
        'municipality_expiry_date',

        'region_id',
        'city_id',
        'map_location',
        'bank_name',
        'beneficiary_name',
        'account_number',
        'iban',
        'review_status',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'product_types' => 'array',
            'commercial_issue_date' => 'date',
            'commercial_expiry_date' => 'date',
            'municipality_issue_date' => 'date',
            'municipality_expiry_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected array $searchableFields = ['name', 'email', 'phone', 'account_type', 'review_status'];

    protected array $sortableColumns = ['id', 'name', 'email', 'phone', 'account_type', 'review_status', 'is_active', 'created_at'];

    protected string $searchDateField = 'created_at';

    protected array $autoMedia = [
        'logo' => 'supplier_logo',
        'commercial_document' => 'supplier_commercial_document',
        'tax_certificate_image' => 'supplier_tax_certificate',
        'municipality_license_image' => 'supplier_municipality_license',
        'phone_ownership_image' => 'supplier_phone_ownership',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(\Modules\Setting\Models\City::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(\Modules\Setting\Models\Region::class);
    }

    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function files(): HasMany
    {
        return $this->hasMany(SupplierFile::class);
    }

    public function productVariants(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Product\Models\ProductVariant::class, 'supplier_id');
    }

    public function supplierAuctions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Auction\Models\AuctionSupplier::class, 'supplier_id');
    }

    public function scopeCanServeAuction($query, $auction): void
    {
        $auctionId = is_object($auction) ? (int) $auction->getKey() : (int) $auction;
        $query->whereRaw("
            NOT EXISTS (
                SELECT 1 FROM auction_items ai
                WHERE ai.auction_id = ?
                  AND NOT EXISTS (
                     SELECT 1 FROM product_variants pv
                     WHERE pv.product_id = ai.product_id
                       AND pv.variant_id = ai.variant_id
                       AND pv.supplier_id = suppliers.id
                       AND pv.is_active = 1
                       AND pv.is_available = 1
                  )
            )
        ", [$auctionId]);
    }

    public function deviceTokens(): MorphMany
    {
        return $this->morphMany(\App\Models\DeviceToken::class, 'tokenable');
    }

    protected function generateOtpCode(?int $length = null): string
    {
        $length = $length ?? 5;

        if (env('APP_ENV') == 'local') {
            return str_pad('12345', $length, '0');
        }

        $min = (int) str_pad('1', $length, '0');
        $max = (int) str_pad('9', $length, '9');

        return (string) random_int($min, $max);
    }


      public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('supplier_logo') ?: asset('storage/images/default.png');
    }

    public function ratings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Auction\Models\AuctionRating::class, 'rated_target_id')
                    ->where('rated_type', \Modules\Auction\Models\AuctionRating::TYPE_SUPPLIER);
    }

    public function getAvgRatingAttribute()
    {
        return round((float) $this->ratings()->avg('rating'), 2);
    }
}
