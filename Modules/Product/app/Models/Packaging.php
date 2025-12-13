<?php

namespace Modules\Product\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Packaging extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'packaging';

    protected $fillable = ['name'];

    protected array $translatable = ['name'];
}
