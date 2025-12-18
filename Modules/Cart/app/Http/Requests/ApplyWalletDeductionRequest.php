<?php

namespace Modules\Cart\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class ApplyWalletDeductionRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01',
        ];
    }
}
