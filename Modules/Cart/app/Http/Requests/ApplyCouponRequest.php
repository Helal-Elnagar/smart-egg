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
}


