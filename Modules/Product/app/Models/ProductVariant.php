<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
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

    public function variant(): BelongsTo
    {
        return $this->belongsTo(Variant::class);
    }

    public function priceHistory()
    {
        return $this->hasMany(PriceHistory::class);
    }
}
