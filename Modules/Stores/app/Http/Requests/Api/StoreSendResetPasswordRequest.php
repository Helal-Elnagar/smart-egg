<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class StoreSendResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'mobile_number' => [
                'required',
                'string',
                'exists:stores,mobile_number',
                'regex:/^5\d{8}$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.required' => 'رقم الجوال مطلوب',
            'mobile_number.regex'    => 'رقم الجوال يجب أن يكون رقم سعودي مكون من 9 أرقام ويبدأ بالرقم 5',
        ];
    }
}
