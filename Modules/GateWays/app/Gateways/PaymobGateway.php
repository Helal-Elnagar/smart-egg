<?php

namespace Modules\GateWays\Gateways;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PaymobGateway extends PaymentGateway
{
    public function authenticate(): string
    {
        $apiKey = (string) ($this->config['api_key'] ?? '');
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://accept.paymob.com/api'), '/');

        try {
            $response = Http::withoutVerifying()->timeout(10)->post(
                'https://accept.paymob.com/api/auth/tokens',
                ['api_key' => $apiKey]
            );
        } catch (ConnectionException $e) {
            Log::error('Paymob auth connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('Paymob authentication connection error');
        }

        if (! $response->successful()) {
            Log::error('Paymob auth failed', ['status' => $response->status(), 'body' => $response->json()]);
            throw new RuntimeException('Paymob authentication failed');
        }

        $token = (string) ($response->json('token') ?? '');
        if ($token === '') {
            throw new RuntimeException('Paymob authentication token missing');
        }

        return $token;
    }

    public function createPaymentRequest(array $payload): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://accept.paymob.com/api'), '/');
        $integrationId = (int) ($this->config['integration_id'] ?? 0);

        $authToken = $this->authenticate();

        try {
            $orderRes = Http::withoutVerifying()->timeout(10)->post($base.'/ecommerce/orders', [
                'auth_token' => $authToken,
                'delivery_needed' => false,
                'amount_cents' => (int) $payload['amount_cents'],
                'currency' => (string) ($payload['currency'] ?? 'EGP'),
                'merchant_order_id' => (string) ($payload['merchant_order_id'] ?? uniqid('order_', true)),
                'items' => $payload['items'] ?? [],
            ]);
        } catch (ConnectionException $e) {
            Log::error('Paymob order connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('Paymob order connection error');
        }

        if (! $orderRes->successful()) {
            Log::error('Paymob order creation failed', ['status' => $orderRes->status(), 'body' => $orderRes->json()]);
            throw new RuntimeException('Paymob order creation failed');
        }

        $orderId = (int) $orderRes->json('id');

        $billingData = $payload['billing_data'] ?? [
            'first_name' => 'NA',
            'last_name' => 'NA',
            'email' => 'na@example.com',
            'phone_number' => '0000000000',
            'apartment' => 'NA',
            'floor' => 'NA',
            'street' => 'NA',
            'building' => 'NA',
            'shipping_method' => 'NA',
            'postal_code' => '0000',
            'city' => 'NA',
            'country' => 'EG',
            'state' => 'NA',
        ];

        try {
            $paymentKeyRes = Http::withoutVerifying()->timeout(10)->post($base.'/acceptance/payment_keys', [
                'auth_token' => $authToken,
                'amount_cents' => (int) $payload['amount_cents'],
                'expiration' => 3600,
                'order_id' => $orderId,
                'billing_data' => $billingData,
                'currency' => (string) ($payload['currency'] ?? 'EGP'),
                'integration_id' => $integrationId,
            ]);
        } catch (ConnectionException $e) {
            Log::error('Paymob payment key connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('Paymob payment key connection error');
        }

        if (! $paymentKeyRes->successful()) {
            Log::error('Paymob payment key failed', ['status' => $paymentKeyRes->status(), 'body' => $paymentKeyRes->json()]);
            throw new RuntimeException('Paymob payment key creation failed');
        }

        $paymentToken = (string) $paymentKeyRes->json('token');
        $redirectUrl = 'https://accept.paymob.com/api/acceptance/iframes/'.($this->config['iframe_id'] ?? '').'?payment_token='.$paymentToken;

        return [
            'order_id' => $orderId,
            'payment_token' => $paymentToken,
            'redirect_url' => $redirectUrl,
        ];
    }

    public function checkTransactionStatus(string $transactionId): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://accept.paymob.com/api'), '/');
        $authToken = $this->authenticate();

        try {
            $res = $this->http()->withToken($authToken)->get($base.'/acceptance/transactions/'.$transactionId);
        } catch (ConnectionException $e) {
            Log::error('Paymob transaction status connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('Paymob transaction status connection error');
        }

        if (! $res->successful()) {
            Log::error('Paymob transaction status failed', ['status' => $res->status(), 'body' => $res->json()]);
            throw new RuntimeException('Paymob transaction status retrieval failed');
        }

        return (array) $res->json();
    }

    public function validateWebhook(Request $request): bool
    {
        $hmacSecret = (string) ($this->config['hmac_secret'] ?? '');
        $payload = $request->input('obj', []);
        $provided = (string) ($request->input('hmac') ?? '');

        $fields = (array) ($this->config['hmac_fields'] ?? []);
        $concatenated = '';
        foreach ($fields as $field) {
            $value = data_get($payload, $field, '');
            if (is_bool($value)) {
                $concatenated .= $value ? 'true' : 'false';
            } elseif (is_scalar($value)) {
                $concatenated .= (string) $value;
            } else {
                $concatenated .= '';
            }
        }

        $calculated = hash_hmac('sha512', $concatenated, $hmacSecret);

        return hash_equals($calculated, $provided);
    }

    public function handleWebhook(Request $request): array
    {
        if (! $this->validateWebhook($request)) {
            Log::warning('Invalid Paymob webhook signature', ['payload' => $request->all()]);

            return ['valid' => false];
        }

        $obj = (array) $request->input('obj', []);
        $success = (bool) ($obj['success'] ?? false);
        $transaction = (array) ($obj['transaction'] ?? []);
        $order = (array) ($obj['order'] ?? []);

        Log::info('Paymob webhook processed', [
            'success' => $success,
            'transaction' => $transaction,
            'order' => $order,
        ]);

        return [
            'valid' => true,
            'success' => $success,
            'transaction' => $transaction,
            'order' => $order,
        ];
    }

    private function http(): PendingRequest
    {
        return Http::withoutVerifying()->timeout(10);
    }
}
