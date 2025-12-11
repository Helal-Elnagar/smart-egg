<?php

namespace Modules\Product\Models;

use App\Traits\HasAutoMedia;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;

class Product extends Model implements HasMedia
{
    use HasAutoMedia, HasFactory, LogsLocalizedActivity, Searchable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'base_price',
        'discount_percentage',
        'quantity',
        'package_id',
        'unit_id',
        'product_type',
        'is_active',
        'is_refunded',
    ];

    // Searchable trait configuration
    protected $searchableFields = ['name', 'description'];

    protected $sortableColumns = ['id', 'name', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected static function newFactory(): ProductFactory
    {
        return ProductFactory::new();
    }

    protected array $autoMedia = [
        // Single file: request field "image" -> collection "products"
        'image' => 'products',
        // Multiple files: request field "gallery[]" -> collection "product_gallery"
        'gallery' => ['collection' => 'product_gallery', 'multiple' => true],
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('products')
            ->singleFile()
            ->useFallbackUrl(asset('storage/images/default.png'))
            ->useFallbackPath(public_path('storage/images/default.png'));
    }

    public function getImageAttribute()
    {
        return $this->getFirstMediaUrl('products') ?: asset('storage/images/default.png');
    }

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('products');
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'product_unit')->withTimestamps();
    }

    public function packaging()
    {
        return $this->belongsToMany(Packaging::class, 'product_packaging')->withTimestamps();
    }

    public function prices()
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function getFinalPriceAttribute()
    {
        if ($this->discount_percentage) {
            return $this->base_price - ($this->base_price * $this->discount_percentage / 100);
        }

        return $this->base_price;
    }
}
