<?php

namespace Modules\Content\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Faq extends Model
{
    use HasFactory, HasTranslations, LogsLocalizedActivity, Searchable;

    protected $translatable = ['question', 'answer'];

    protected $fillable = ['question', 'answer', 'sort_order', 'is_active'];

    protected $casts = [
        'question' => 'array',
        'answer' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $searchableFields = ['question'];

    protected $sortableColumns = ['id', 'sort_order', 'is_active', 'created_at'];

    protected $searchDateField = 'created_at';
}
