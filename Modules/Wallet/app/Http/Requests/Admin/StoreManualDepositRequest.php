<?php

namespace Modules\Wallet\Http\Requests\Admin;

use App\Http\Requests\BasicAdminRequest;

class StoreManualDepositRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'type' => 'required|in:organization,shop',
            'entity_id' => 'required|integer',
            'amount' => 'required|numeric|min:1',
        ];
    }
}
