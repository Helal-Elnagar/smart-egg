<?php

namespace Modules\Setting\Models;

use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class District extends Model
{
    use HasTranslations, LogsLocalizedActivity;

    protected $fillable = ['name', 'status', 'city_id'];

    public $translatable = ['name'];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
