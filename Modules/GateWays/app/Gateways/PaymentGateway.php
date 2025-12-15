<?php

namespace Modules\GateWays\Gateways;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

abstract class PaymentGateway
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function logger(): Log
    {
        return Log::channel($this->config['log_channel'] ?? config('logging.default'));
    }

    abstract public function authenticate(): string;

    abstract public function createPaymentRequest(array $payload): array;

    abstract public function checkTransactionStatus(string $transactionId): array;

    abstract public function validateWebhook(Request $request): bool;

    abstract public function handleWebhook(Request $request): array;
}
