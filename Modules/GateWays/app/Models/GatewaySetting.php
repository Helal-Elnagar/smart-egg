<?php

namespace Modules\GateWays\App\Models;

use Illuminate\Database\Eloquent\Model;

class GatewaySetting extends Model
{
    protected $table = 'gateway_settings';

    protected $fillable = [
        'driver', 'base_url', 'api_key', 'integration_id', 'iframe_id', 'hmac_secret', 'test_mode', 'is_default',
    ];

    protected function casts(): array
    {
        return [
            'integration_id' => 'integer',
            'test_mode' => 'boolean',
            'is_default' => 'boolean',

        ];
    }
}
