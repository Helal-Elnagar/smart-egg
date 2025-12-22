<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class SendResetPasswordRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', 'exists:users,phone'],
        ];
    }
}
