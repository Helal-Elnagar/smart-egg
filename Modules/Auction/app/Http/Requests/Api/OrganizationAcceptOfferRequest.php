<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;
use Illuminate\Validation\Validator;

class OrganizationAcceptOfferRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'offer_id' => ['required', 'exists:auction_offers,id'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'bank_id' => ['nullable', 'exists:banks,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($v) {
            $data = $this->all();
            if (empty($data['payment_method_id']) && empty($data['bank_id']) && empty($data['company_id'])) {
                $v->errors()->add('payment', 'يرجى اختيار طريقة دفع.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'offer_id' => 'رقم العرض',
            'payment_method_id' => 'طريقة الدفع',
            'bank_id' => 'البنك',
            'company_id' => 'الشركة',
        ];
    }

    public function messages(): array
    {
        return [
            'offer_id.required' => 'رقم العرض مطلوب.',
            'offer_id.exists' => 'رقم العرض غير صحيح.',
            'payment_method_id.exists' => 'طريقة الدفع غير صحيحة.',
            'bank_id.exists' => 'البنك المحدد غير صحيح.',
            'company_id.exists' => 'الشركة المحددة غير صحيحة.',
        ];
    }
}
