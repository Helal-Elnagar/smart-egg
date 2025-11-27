<?php

namespace Modules\Wallet\Http\Requests\API;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class DepositRequest extends BasicRequest
{

    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ];
    }
}
