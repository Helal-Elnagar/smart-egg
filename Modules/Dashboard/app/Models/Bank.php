<?php

namespace Modules\Dashboard\Models;

use App\Traits\HasAutoMedia;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;

class Bank extends Model implements HasMedia
{
    use HasAutoMedia, HasFactory, Searchable;

    protected $fillable = [
        'name',
        'is_active',
        'account_number',
        'branch_address',
        'iban',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected array $searchableFields = ['name'];

    protected array $sortableColumns = ['id', 'name', 'is_active', 'created_at'];

    protected string $searchDateField = 'created_at';

    protected array $autoMedia = [
        'image' => 'banks',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banks')
            ->singleFile()
            ->useFallbackUrl(asset('storage/images/default.png'))
            ->useFallbackPath(public_path('storage/images/default.png'));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('banks') ?: asset('storage/images/default.png');
    }
}
