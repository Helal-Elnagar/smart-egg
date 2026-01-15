<?php

namespace Modules\Notification\App\Http\Requests\PushNotification;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:60'],
            'title_en' => ['required', 'string', 'max:60'],
            'message_ar' => ['required', 'string', 'max:500'],
            'message_en' => ['required', 'string', 'max:500'],
            'audience' => ['required', 'in:store,organization,supplier'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_ar.required' => 'العنوان باللغة العربية مطلوب',
            'title_ar.max' => 'العنوان باللغة العربية يجب ألا يزيد عن 60 حرفاً',

            'title_en.required' => 'العنوان باللغة الإنجليزية مطلوب',
            'title_en.max' => 'العنوان باللغة الإنجليزية يجب ألا يزيد عن 60 حرفاً',

            'message_ar.required' => 'نص الرسالة باللغة العربية مطلوب',
            'message_ar.max' => 'نص الرسالة باللغة العربية يجب ألا يزيد عن 500 حرف',

            'message_en.required' => 'نص الرسالة باللغة الإنجليزية مطلوب',
            'message_en.max' => 'نص الرسالة باللغة الإنجليزية يجب ألا يزيد عن 500 حرف',

            'audience.required' => 'نوع الفئة المستهدفة مطلوب',
            'audience.in' => 'نوع الفئة المستهدفة غير صحيح',
        ];
    }
}
