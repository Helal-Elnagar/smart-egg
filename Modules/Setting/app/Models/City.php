<?php

namespace Modules\Setting\Models;

use App\Models\User;
use App\Traits\LogsLocalizedActivity;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class City extends Model
{
    use HasTranslations, LogsLocalizedActivity, Searchable;

    protected $fillable = ['name', 'region_id', 'country_id'];

    public $translatable = ['name'];

    /**
     * Searchable trait configuration
     */
    protected $searchableFields = ['name'];

    protected $sortableColumns = ['id', 'name', 'created_at'];

    protected $searchDateField = 'created_at';

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'city_id', 'id');
    }

    public function getUsersCountAttribute()
    {
        return $this->users()->where('type', 'client')->count();
    }

    public function getProvidersCountAttribute()
    {
        return $this->users()->where('type', 'provider')->count();
    }
}
