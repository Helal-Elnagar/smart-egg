<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendResetOtp extends BasicRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'phone' => ['required', 'string', Rule::exists('users', 'phone')],
        ];
    }
}


