<?php

namespace Modules\Content\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasFactory, HasTranslations, LogsLocalizedActivity, Searchable;

    protected $translatable = ['title', 'content'];

    protected $fillable = ['title', 'content', 'slug', 'is_active'];

    protected $casts = [
        'title' => 'array',
        'content' => 'array',
    ];

    protected $searchableFields = ['title', 'slug'];

    protected $sortableColumns = ['id', 'title', 'slug', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';
}
