<?php

namespace Modules\Content\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Banner extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LogsLocalizedActivity, Searchable;

    protected $fillable = [
        'link',
        'is_active',
    ];

    protected $searchableFields = ['link'];

    protected $sortableColumns = ['id', 'link', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banner_ar')->singleFile();
        $this->addMediaCollection('banner_en')->singleFile();
    }

    public function getBannerArUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('banner_ar');
    }

    public function getBannerEnUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('banner_en');
    }
}
