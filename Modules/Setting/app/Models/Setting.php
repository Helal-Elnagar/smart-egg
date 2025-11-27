<?php

namespace Modules\Setting\Models;

use App\Traits\LogsLocalizedActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use Modules\Setting\Database\Factories\SettingFactory;

class Setting extends Model
{
    use HasFactory, LogsLocalizedActivity;

    protected $fillable = ['key', 'value'];

    // protected static function newFactory(): SettingFactory
    // {
    //     // return SeetingFactory::new();
    // }
}
