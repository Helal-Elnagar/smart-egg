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

        // If no DB setting, fallback to config
        if (! $override) {
            $configKey = 'gateways.drivers.'.$name;
            if (! config($configKey) && ! config('gateways.drivers.paymob.'.$name)) { // Handle nested config structure
                 // The config structure in gateways.php is a bit weird, paymob wraps others?
                 // Let's check config file again.
                 // It seems 'myfatoorah' is INSIDE 'paymob' array in the config file shown?
                 // Wait, lines 45-60 are inside 'drivers' -> 'paymob' -> 'myfatoorah'?
                 // No, indentation looks like 'drivers' -> 'paymob' ... then 'myfatoorah' is separate?
                 // Let's look closely at indentation in previous read.
                 // line 8: 'drivers' => [
                 // line 9: 'paymob' => [ ...
                 // line 45: 'myfatoorah' => [ ... ]
                 // It seems myfatoorah IS inside paymob array based on indentation? 
                 // line 9 opens [, line 61 closes ].
                 // Yes, 'myfatoorah' is inside 'paymob'. This looks like a config structure error or I am misreading.
                 // Let's assume standard config access first.
            }
            
            // If still missing, throw exception but let's try to be lenient if config exists
        }

        $driverConfig = [];
        
        if ($name === 'paymob') {
             $driverConfig = [
                'base_url' => $override?->base_url ?: config('gateways.drivers.paymob.base_url', 'https://accept.paymob.com/api'),
                'api_key' => $override?->api_key ?: config('gateways.drivers.paymob.api_key', ''),
                'integration_id' => $override?->integration_id ?: config('gateways.drivers.paymob.integration_id', 0),
                'iframe_id' => $override?->iframe_id ?: config('gateways.drivers.paymob.iframe_id', ''),
                'hmac_secret' => $override?->hmac_secret ?: config('gateways.drivers.paymob.hmac_secret', ''),
                'hmac_fields' => config('gateways.drivers.paymob.hmac_fields', []),
                'log_channel' => config('gateways.log_channel'),
            ];
             if ($override?->test_mode) {
                $driverConfig['base_url'] = 'https://accept.paymob.com/api';
            }
            return new PaymobGateway($driverConfig);
        }

        if ($name === 'myfatoorah') {
             // Fix config path because of weird nesting in provided file or standard path
             // Assuming we fix config or access it where it is.
             // If it is nested: config('gateways.drivers.paymob.myfatoorah')
             $mfConfig = config('gateways.drivers.myfatoorah') ?? config('gateways.drivers.paymob.myfatoorah');
             
             return new MyFatoorahGateway([
                'base_url' => $override?->test_mode
                    ? 'https://apitest.myfatoorah.com'
                    : ($override?->base_url ?: ($mfConfig['base_url'] ?? 'https://api-sa.myfatoorah.com')),
                'api_key' => $override?->api_key ?: ($mfConfig['api_key'] ?? ''),
                'payment_method_id' => (int) ($mfConfig['payment_method_id'] ?? 2),
                'callback_url' => (string) ($mfConfig['callback_url'] ?? url('success/callback')),
                'error_url' => (string) ($mfConfig['error_url'] ?? url('error/callback')),
                'status_key_type' => (string) ($mfConfig['status_key_type'] ?? 'InvoiceId'),
                'log_channel' => config('gateways.log_channel'),
            ]);
        }

        throw new InvalidArgumentException('Unsupported gateway driver: '.$name);
    }

    public function default(): PaymentGateway
    {
        $record = GatewaySetting::query()->where('is_default', true)->first();
        $default = $record ? (string) $record->driver : (string) config('gateways.default', 'paymob');

        return $this->driver($default);
    }
}
