<?php

namespace Modules\GateWays\Gateways;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MyFatoorahGateway extends PaymentGateway
{
    public function authenticate(): string
    {
        $apiKey = (string) ($this->config['api_key'] ?? '');
        if ($apiKey === '') {
            throw new RuntimeException('MyFatoorah API key missing');
        }

        return $apiKey;
    }

    public function createPaymentRequest(array $payload): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://api-sa.myfatoorah.com'), '/');
        $token = $this->authenticate();

        $amountCents = (int) ($payload['amount_cents'] ?? 0);
        $amount = round($amountCents / 100, 2);
        $currency = (string) ($payload['currency'] ?? 'SAR');
        $callbackUrl = (string) ($this->config['callback_url'] ?? url('gateways/myfatoorah/success/callback'));
        $errorUrl = (string) ($this->config['error_url'] ?? url('gateways/myfatoorah/error/callback'));

        $billing = (array) ($payload['billing_data'] ?? []);

        $customerName = trim((string) ($billing['first_name'] ?? 'Customer').' '.(string) ($billing['last_name'] ?? ''));
        $notification = (string) ($payload['notification_option'] ?? 'LNK');
        $language = strtolower((string) ($payload['lang'] ?? 'en')) === 'ar' ? 'AR' : 'EN';
        $customerRef = (string) ($payload['merchant_order_id'] ?? uniqid('order_', true));

        $address = [
            'Block' => (string) ($billing['apartment'] ?? ''),
            'Street' => (string) ($billing['street'] ?? ''),
            'HouseBuildingNo' => (string) ($billing['building'] ?? ''),
            'Address' => (string) ($billing['address'] ?? ''),
            'AddressInstructions' => (string) ($billing['instructions'] ?? ''),
        ];

        $items = (array) ($payload['items'] ?? []);

        $data = [
            'CustomerName' => $customerName,
            'NotificationOption' => $notification,
            'CustomerEmail' => (string) ($billing['email'] ?? ''),
            'CustomerMobile' => (string) ($billing['phone_number'] ?? ''),
            'InvoiceValue' => $amount,
            'DisplayCurrencyIso' => $currency,
            'CallBackUrl' => $callbackUrl,
            'ErrorUrl' => $errorUrl,
            'Language' => $language,
            'CustomerReference' => $customerRef,
            'CustomerAddress' => $address,
            'UserDefinedField' => (string) ($payload['user_defined_field'] ?? ''),
        ];

        if (! empty($items)) {
            $data['InvoiceItems'] = array_map(static function ($item) {
                return [
                    'ItemName' => (string) ($item['name'] ?? 'Item'),
                    'Quantity' => (int) ($item['quantity'] ?? 1),
                    'UnitPrice' => (float) ($item['unit_price'] ?? (float) ($item['price'] ?? 0)),
                ];
            }, $items);
        }

        try {
            $res = $this->http()->withToken($token)->post($base.'/v2/SendPayment', $data);
        } catch (ConnectionException $e) {
            Log::error('MyFatoorah send payment connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('MyFatoorah send payment connection error');
        }

        if (! $res->successful()) {
            Log::error('MyFatoorah send payment failed', ['status' => $res->status(), 'body' => $res->json()]);
            throw new RuntimeException('MyFatoorah send payment failed');
        }

        $body = (array) $res->json();
        $dataOut = (array) ($body['Data'] ?? []);
        $invoiceId = (string) ($dataOut['InvoiceId'] ?? '');
        $invoiceUrl = (string) ($dataOut['InvoiceURL'] ?? '');

        if ($invoiceId === '' || $invoiceUrl === '') {
            throw new RuntimeException('MyFatoorah response missing invoice or URL');
        }

        return [
            'order_id' => $invoiceId,
            'payment_token' => $invoiceId,
            'redirect_url' => $invoiceUrl,
        ];
    }

    public function checkTransactionStatus(string $key): array
    {
        $base = rtrim((string) ($this->config['base_url'] ?? 'https://api.myfatoorah.com'), '/');
        $token = $this->authenticate();

        $payload = [
            'Key' => $key,
            'KeyType' => (string) ($this->config['status_key_type'] ?? 'InvoiceId'),
        ];

        try {
            $res = $this->http()->withToken($token)->post($base.'/v2/GetPaymentStatus', $payload);
        } catch (ConnectionException $e) {
            Log::error('MyFatoorah status connection error', ['message' => $e->getMessage()]);
            throw new RuntimeException('MyFatoorah status connection error');
        }

        if (! $res->successful()) {
            Log::error('MyFatoorah status failed', ['status' => $res->status(), 'body' => $res->json()]);
            throw new RuntimeException('MyFatoorah status retrieval failed');
        }

        return (array) $res->json();
    }

    public function validateWebhook(Request $request): bool
    {
        return true;
    }

    public function handleWebhook(Request $request): array
    {
        $payload = (array) $request->all();
        $success = (bool) ($payload['IsSuccess'] ?? false);
        $data = (array) ($payload['Data'] ?? []);
        $invoiceId = (string) ($data['InvoiceId'] ?? '');
        $status = (string) ($data['InvoiceStatus'] ?? '');

        $ok = $success && strtolower($status) === 'paid';

        Log::info('MyFatoorah webhook processed', [
            'success' => $ok,
            'invoiceId' => $invoiceId,
            'raw' => $payload,
        ]);

        return [
            'valid' => true,
            'success' => $ok,
            'transaction' => $data,
            'order' => ['id' => $invoiceId],
        ];
    }

    private function http(): PendingRequest
    {
        return Http::withoutVerifying()->timeout(10);
    }
}
