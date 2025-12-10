<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreResendOtpRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', 'exists:stores,mobile_number'],
        ];
    }
}
