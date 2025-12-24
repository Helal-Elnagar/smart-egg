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
            'payment_method_id' => 'nullable|exists:payment_methods,id',
        ];
    }
}
