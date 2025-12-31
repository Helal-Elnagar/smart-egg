<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationConfirmPaymentRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'attachments' => ['required', 'array'],
            'attachments.*' => ['file', 'mimes:jpeg,png,jpg,pdf,doc,docx', 'max:10240'],
        ];
    }
    public function messages()
    {
        return [
            'attachments.required' => 'مطلوب إرفاق ملفات',
        ];
    }
}

