<?php

namespace Modules\GateWays\Tests\Unit;

use Illuminate\Support\Facades\Http;
use Modules\GateWays\Gateways\PaymobGateway;
use Tests\TestCase;

class PaymobGatewayTest extends TestCase
{
    public function test_authenticate_returns_token(): void
    {
        Http::fake([
            'accept.paymob.com/api/auth/tokens' => Http::response(['token' => 'abc123'], 200),
        ]);

        $gateway = new PaymobGateway([
            'api_key' => 'key',
            'base_url' => 'https://accept.paymob.com/api',
        ]);

        $this->assertSame('abc123', $gateway->authenticate());
    }

    public function test_create_payment_request_returns_redirect_url(): void
    {
        Http::fake([
            'accept.paymob.com/api/auth/tokens' => Http::response(['token' => 'abc123'], 200),
            'accept.paymob.com/api/ecommerce/orders' => Http::response(['id' => 987], 200),
            'accept.paymob.com/api/acceptance/payment_keys' => Http::response(['token' => 'paytok'], 200),
        ]);

        $gateway = new PaymobGateway([
            'api_key' => 'key',
            'base_url' => 'https://accept.paymob.com/api',
            'integration_id' => 111,
            'iframe_id' => '4567',
        ]);

        $result = $gateway->createPaymentRequest([
            'amount_cents' => 1000,
            'currency' => 'EGP',
        ]);

        $this->assertSame(987, $result['order_id']);
        $this->assertSame('paytok', $result['payment_token']);
        $this->assertStringContainsString('iframes/4567?payment_token=paytok', $result['redirect_url']);
    }
}
