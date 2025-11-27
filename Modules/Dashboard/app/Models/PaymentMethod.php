<?php

namespace Modules\Dashboard\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PaymentMethod extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, LogsLocalizedActivity, Searchable;

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name'];

    protected $sortableColumns = ['id', 'name', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('image');
    }

    public function orders()
    {
        return $this->hasMany(\Modules\Order\Models\Order::class);
    }
}
