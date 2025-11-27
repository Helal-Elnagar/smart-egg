<?php

namespace Modules\Setting\Models;

use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasTranslations, LogsLocalizedActivity, Searchable;

    protected $fillable = ['name', 'key', 'currency', 'currency_code', 'iso2', 'iso3', 'flag'];

    public $translatable = ['name', 'currency'];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name'];

    protected $sortableColumns = ['id', 'name', 'created_at'];

    protected $searchDateField = 'created_at';

    public function regions()
    {
        return $this->hasMany(Region::class, 'country_id', 'id');
    }

    public function cities()
    {
        return $this->hasMany(City::class, 'country_id', 'id');
    }
}
