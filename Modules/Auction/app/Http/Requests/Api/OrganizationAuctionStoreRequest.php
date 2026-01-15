<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationAuctionStoreRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'product_type' => ['required'],
            'product_type.*' => ['string'],
            'payment_type' => ['required', 'in:gateway,bank,company'],
            'payment_method_id' => ['prohibited'],
            'address_id' => ['required', 'exists:addresses,id'],
            'delivery_duration' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['prohibited'],
            'items.*.variant_id' => ['required', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:jpeg,png,jpg,pdf,doc,docx', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_type.required' => 'حقل نوع المنتج مطلوب.',
            'payment_type.required' => 'حقل نوع الدفع مطلوب.',
            'address_id.required' => 'حقل عنوان التوصيل مطلوب.',
            'delivery_duration.required' => 'حقل مدة التوصيل مطلوبة.',
            'items.required' => 'حقل المنتجات مطلوبة.',
        ];
    }
}
