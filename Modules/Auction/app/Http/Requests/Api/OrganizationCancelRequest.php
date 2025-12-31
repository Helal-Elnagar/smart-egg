<?php

namespace Modules\Auction\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;

class OrganizationCancelRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'reason_id' => ['nullable', 'integer', 'exists:reasons,id', 'required_without:reason_notes'],
            'reason_notes' => ['nullable', 'string', 'max:1000', 'required_without:reason_id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'reason_id' => 'سبب الإلغاء',
            'reason_notes' => 'الملاحظات',
        ];
    }

    public function messages(): array
    {
        return [
            'reason_id.exists' => 'سبب الإلغاء غير صحيح.',
            'reason_notes.max' => 'سبب الإلغاء يجب أن يكون أقل من 1000 حرف.',
            'reason_id.required_without' => 'حقل سبب الإلغاء مطلوب عند عدم وجود ملاحظات.',
            'reason_notes.required_without' => 'حقل الملاحظات مطلوب عند عدم اختيار سبب للإلغاء.',
        ];
    }
}

