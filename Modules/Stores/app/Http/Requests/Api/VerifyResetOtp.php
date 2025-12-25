<?php

namespace Modules\Stores\Http\Requests\Api;

use Illuminate\Validation\Rule;
use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class VerifyResetOtp extends BasicRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'mobile_number' => ['required', 'string', Rule::exists('stores', 'mobile_number')],
            'otp' => ['required', 'string', Rule::exists('otps', 'otp')],
        ];
    }
}
