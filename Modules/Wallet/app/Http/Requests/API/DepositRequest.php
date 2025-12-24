<?php

namespace Modules\Wallet\Http\Requests\API;

use App\Http\Requests\BasicRequest;

class DepositRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            // 'channel' => 'required|string|in:card,digital_wallet,bank_transfer',
            'payment_method_id' => 'required|integer|exists:payment_methods,id',
            'gateway_reference' => 'nullable|string|max:100',
            'receipt' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120|required_if:channel,bank_transfer',
        ];
    }
}
