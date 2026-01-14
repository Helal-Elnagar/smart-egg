<?php

namespace Modules\Setting\App\Http\Requests\ContactUs;

use App\Http\Requests\BasicRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreRequest extends BasicRequest
{
    public function rules(): array
    {
        $rules = [
            'message_type' => ['required', 'string', 'max:255', Rule::in(['complaint', 'suggestion'])],
            'message_text' => 'required|string|min:10|max:1000',
            'message_address' => 'required|string|max:255',
            'city_id' => 'nullable|exists:cities,id',
        ];

        if (Auth::check()) {
            $rules['name'] = 'nullable|string|max:255';
            $rules['email'] = 'nullable|email|max:255';
            $rules['phone'] = ['nullable', 'string', 'regex:/^\d{9,15}$/'];
        } else {
            $rules['name'] = 'required|string|min:2|max:255';
            $rules['email'] = 'required|email|max:255';
            $rules['phone'] = ['required', 'string', 'regex:/^\d{9,15}$/'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'message_type.required' => 'حقل نوع الرسالة مطلوب.',
            'message_type.in' => 'نوع الرسالة يجب أن يكون إما شكوى أو اقتراح.',
            'message_text.required' => 'حقل نص الرسالة مطلوب.',
            'message_text.min' => 'حقل نص الرسالة يجب أن يكون على الأقل 10 أحرف.',
            'message_text.max' => 'حقل نص الرسالة يجب ألا يتجاوز 1000 حرف.',
            'message_address.required' => 'حقل العنوان مطلوب.',
            'name.required' => 'حقل الاسم مطلوب.',
            'name.min' => 'حقل الاسم يجب أن يكون على الأقل 2 أحرف.',
            'name.max' => 'حقل الاسم يجب ألا يتجاوز 255 حرف.',
            'email.required' => 'حقل البريد الإلكتروني مطلوب.',
            'email.email' => 'حقل البريد الإلكتروني يجب أن يكون بريد صالح.',
            'email.max' => 'حقل البريد الإلكتروني يجب ألا يتجاوز 255 حرف.',
            'phone.required' => 'حقل الهاتف مطلوب.',
            'phone.regex' => 'حقل الهاتف غير صالح.',
            'phone.min' => 'حقل الهاتف يجب أن يكون على الأقل 9 أرقام.',
            'phone.max' => 'حقل الهاتف يجب ألا يتجاوز 20 رقم.',
            'city_id.exists' => 'المدينة المختارة غير موجودة.',
        ];
    }
}
