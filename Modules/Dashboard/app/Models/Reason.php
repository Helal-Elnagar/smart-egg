<?php

namespace Modules\Dashboard\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dashboard\Enums\ReasonType;
use Spatie\Translatable\HasTranslations;

class Reason extends Model
{
    use HasFactory, HasTranslations, LogsLocalizedActivity, Searchable;

    protected $fillable = [
        'name',
        'type',
    ];

    protected $casts = [
        'name' => 'array',
        'type' => ReasonType::class,
    ];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name', 'type'];

    protected $sortableColumns = ['id', 'name', 'type', 'created_at'];

    protected $searchDateField = 'created_at';

    public function getNameAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);

            return $decoded ?: ['ar' => '', 'en' => ''];
        }

        return $value ?: ['ar' => '', 'en' => ''];
    }
}
