<?php

namespace Modules\Wallet\Http\Requests\API;

use App\Http\Requests\BasicRequest;

class DepositRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string|max:255',
            'payment_method_id' => 'required|exists:payment_methods,id',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'حقل المبلغ مطلوب.',
            'amount.numeric' => 'يجب أن يكون المبلغ رقمًا.',
            'amount.min' => 'يجب ألا يقل المبلغ عن 1.',
            'description.max' => 'يجب ألا يزيد الوصف عن 255 حرفًا.',
            'payment_method_id.exists' => 'طريقة الدفع المحددة غير صالحة.',

        ];
    }
}
