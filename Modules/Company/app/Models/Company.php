<?php

namespace Modules\Company\App\Models;

use App\Traits\HasAutoMedia;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\HasMedia;

class Company extends Model implements HasMedia
{
    use HasFactory, HasAutoMedia, Searchable;

    protected $table = 'companies';

    protected $fillable = [
        'name',
        'type',
        'fees',
        'is_active',
    ];

    protected array $autoMedia = [
        'company_logo' => 'company_logo',
        'gallery' => ['collection' => 'company_gallery', 'multiple' => true],

    ];

    protected $casts = [
        'fees' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    protected array $searchableFields = ['name', 'type'];

    protected array $sortableColumns = ['id', 'name', 'type', 'fees', 'is_active', 'created_at'];

    protected string $searchDateField = 'created_at';

    /**
     * Company types
     */
    public const TYPE_SHIPPING  = 'shipping';
    public const TYPE_FINANCE   = 'finance';
    public const TYPE_INSURANCE = 'insurance';

    public static function types(): array
    {
        return [
            self::TYPE_SHIPPING,
            self::TYPE_FINANCE,
            self::TYPE_INSURANCE,
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('company_logo')
            ->singleFile()
            ->useFallbackUrl(asset('storage/images/default.png'))
            ->useFallbackPath(public_path('storage/images/default.png'));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('company_logo') ?: asset('storage/images/default.png');
    }




}
