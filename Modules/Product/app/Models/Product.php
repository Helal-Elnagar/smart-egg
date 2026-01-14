<?php

namespace Modules\Product\Models;

use App\Traits\HasAutoMedia;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Product extends Model implements HasMedia
{
    use HasAutoMedia, HasFactory, HasTranslations, LogsLocalizedActivity, Searchable, SoftDeletes;

    public $translatable = ['description'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'image',
        'product_type',
        'is_active',
        'discount_percentage',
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
            ->useFallbackUrl(asset('supplier/images/01.png'))
            ->useFallbackPath(public_path('supplier/images/01.png'));
    }

    public function getImageAttribute()
    {
        return $this->getFirstMediaUrl('products') ?: asset('supplier/images/01.png');
    }

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('products');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function packaging()
    {
        return $this->belongsToMany(Packaging::class);
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class);
    }
}
