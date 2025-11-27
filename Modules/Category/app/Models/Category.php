<?php

namespace Modules\Category\Models;

use App\Traits\HasAutoMedia;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Translatable\HasTranslations;

class Category extends Model implements HasMedia
{
    use HasAutoMedia, HasFactory, HasTranslations, LogsLocalizedActivity, Searchable;

    protected $translatable = ['name'];

    protected $fillable = [
        'name',
        'parent_id',
        'is_active',
    ];

    protected $searchableFields = ['name'];

    protected $sortableColumns = ['id', 'name', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    protected static function newFactory(): CategoryFactory
    {
        return CategoryFactory::new();
    }

    protected array $autoMedia = [
        'image' => 'categories',
        'gallery' => ['collection' => 'product_gallery', 'multiple' => true],
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('categories')
            ->singleFile()
            ->useFallbackUrl(asset('storage/images/default.png'))
            ->useFallbackPath(public_path('storage/images/default.png'));
    }

    public function getImageAttribute()
    {
        return $this->getFirstMediaUrl('categories') ?: asset('storage/images/default.png');
    }

    public function getImageUrlAttribute()
    {
        return $this->getFirstMediaUrl('categories');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
