<?php

namespace Modules\Wallet\Http\Requests\API;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends BasicRequest
{

    public function rules(): array
    {
        return [
            'to_user_id' => 'required|exists:users,id|different:from_user_id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
        ];
    }
}
