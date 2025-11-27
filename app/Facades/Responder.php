<?php

namespace App\Facades;

use App\Services\Responder as ServicesResponder;
use Illuminate\Support\Facades\Facade;

class Responder extends Facade
{
    public static function getFacadeAccessor()
    {
        return ServicesResponder::class;
    }
}
