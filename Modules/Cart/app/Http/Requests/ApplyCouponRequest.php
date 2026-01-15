<?php

namespace Modules\Cart\App\Http\Requests;

use App\Http\Requests\BasicRequest;

class ApplyCouponRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'coupon_code' => 'required|string|exists:coupons,code',
        ];
    }

    public function messages(): array
    {
        return [
            'coupon_code.required' => 'حقل رمز الكوبون مطلوب.',
            'coupon_code.exists' => 'رمز الكوبون غير صالح.',
        ];
    }
}
