<?php

namespace Modules\Wallet\Http\Requests\Admin;

use App\Http\Requests\BasicAdminRequest;

class UpdateManualDepositRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
        ];
    }
}
