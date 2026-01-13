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
            'otp' => ['required', 'digits:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.digits' => 'كود التفعيل غير صالح، يجب أن يكون مكونًا من 5 أرقام',
            'otp.required' => 'يجب إدخال كود التفعيل',
        ];
    }
}
