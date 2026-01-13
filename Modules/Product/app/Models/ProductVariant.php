<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasAutoMedia;
use Spatie\MediaLibrary\HasMedia;

class ProductVariant extends Model implements HasMedia
{
    use HasFactory, HasAutoMedia;

    protected $autoMedia = ['image' => 'image'];

    protected $fillable = [
        'product_id',
        'supplier_id',
        'variant_id',
        'weight',
        'units_per_package',
        'items_per_unit',
        'price',
        'total_price',
        'is_active',
        'is_available',
    ];

    protected $casts = [
        'weight' => 'decimal:3',
        'price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_available' => 'boolean',
        'units_per_package' => 'integer',
        'items_per_unit' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(\Modules\Supplier\Models\Supplier::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

     public function getImageAttribute()
    {
        return $this->getFirstMediaUrl('image') ?: asset('supplier/images/01.png');
    }

    public function getIsFavoriteAttribute()
    {
        if (! auth('sanctum')->check()) {
            return false;
        }

        // If relation is eager loaded (e.g. withExists), use it
        if (array_key_exists('favorites_exists', $this->getAttributes())) {
            return $this->attributes['favorites_exists'];
        }

        // Fallback to query
        return $this->favorites()
            ->where('user_id', auth('sanctum')->id())
            ->where('user_type', get_class(auth('sanctum')->user()))
            ->exists();
    }
}
