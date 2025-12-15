<?php

namespace Modules\GateWays\Services;

use Illuminate\Support\Arr;
use InvalidArgumentException;
use Modules\GateWays\App\Models\GatewaySetting;
use Modules\GateWays\Gateways\MyFatoorahGateway;
use Modules\GateWays\Gateways\PaymentGateway;
use Modules\GateWays\Gateways\PaymobGateway;

class GatewayManager
{
    public function driver(string $name): PaymentGateway
    {
        $override = GatewaySetting::query()->where('driver', $name)->first();
        if (! $override) {
            throw new InvalidArgumentException('Gateway driver settings missing: '.$name);
        }

        $driverConfig = [
            'base_url' => $override->base_url ?: 'https://accept.paymob.com/api',
            'api_key' => $override->api_key ?: '',
            'integration_id' => $override->integration_id ?: 0,
            'iframe_id' => $override->iframe_id ?: '',
            'hmac_secret' => $override->hmac_secret ?: (string) Arr::get(config('gateways'), 'drivers.paymob.hmac_secret', ''),
            'hmac_fields' => (array) Arr::get(config('gateways'), 'drivers.paymob.hmac_fields', []),
            'log_channel' => Arr::get(config('gateways'), 'log_channel'),
        ];

        if ($override->test_mode) {
            $driverConfig['base_url'] = 'https://accept.paymob.com/api';
        }

        return match ($name) {
            'paymob' => new PaymobGateway($driverConfig),
            'myfatoorah' => new MyFatoorahGateway([
                'base_url' => $override->test_mode
                    ? 'https://apitest.myfatoorah.com'
                    : ($override->base_url ?: 'https://api-sa.myfatoorah.com'),
                'api_key' => $override->api_key ?: (string) Arr::get(config('gateways'), 'drivers.myfatoorah.api_key', ''),
                'payment_method_id' => (int) Arr::get(config('gateways'), 'drivers.myfatoorah.payment_method_id', 2),
                'callback_url' => (string) Arr::get(config('gateways'), 'drivers.myfatoorah.callback_url', url('gateways/myfatoorah/success')),
                'error_url' => (string) Arr::get(config('gateways'), 'drivers.myfatoorah.error_url', url('gateways/myfatoorah/error')),
                'status_key_type' => (string) Arr::get(config('gateways'), 'drivers.myfatoorah.status_key_type', 'InvoiceId'),
                'log_channel' => Arr::get(config('gateways'), 'log_channel'),
            ]),
            default => throw new InvalidArgumentException('Unsupported gateway driver: '.$name),
        };
    }

    public function default(): PaymentGateway
    {
        $record = GatewaySetting::query()->where('is_default', true)->first();
        $default = $record ? (string) $record->driver : (string) config('gateways.default', 'paymob');

        return $this->driver($default);
    }
}
