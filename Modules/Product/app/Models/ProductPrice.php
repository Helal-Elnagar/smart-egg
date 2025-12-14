<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'unit_id',
        'packaging_id',
        'price',
        'is_active',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function packaging(): BelongsTo
    {
        return $this->belongsTo(Packaging::class);
    }

    protected static function booted(): void
    {
        static::saving(function (ProductPrice $model) {
            $originalPrice = $model->getOriginal('price');
            if ($originalPrice === null || (float) $originalPrice === (float) $model->price) {
                return;
            }

            ProductPriceHistory::query()->create([
                'product_id' => $model->product_id,
                'unit_id' => $model->unit_id,
                'packaging_id' => $model->packaging_id,
                'price' => $model->price,
                'previous_price' => $originalPrice,
                'changed_at' => now(),
            ]);
        });

        static::created(function (ProductPrice $model) {
            ProductPriceHistory::query()->create([
                'product_id' => $model->product_id,
                'unit_id' => $model->unit_id,
                'packaging_id' => $model->packaging_id,
                'price' => $model->price,
                'previous_price' => null,
                'changed_at' => now(),
            ]);
        });
    }
}
