<?php

namespace Modules\User\Models;

use App\Models\User;
use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Cities\Models\City;
use Modules\Cities\Models\District;
use Modules\Cities\Models\Region;
use Spatie\Translatable\HasTranslations;

// use Modules\User\Database\Factories\AddressFactory;

class Address extends Model
{
    use HasFactory, HasTranslations, LogsLocalizedActivity;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
