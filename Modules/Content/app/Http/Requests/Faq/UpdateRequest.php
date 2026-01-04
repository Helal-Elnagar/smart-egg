<?php

namespace Modules\Content\App\Http\Requests\Faq;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $default = config('app.locale', 'ar');

        return [
            'question' => 'required|array',
            "question.$default" => 'required|string|max:255',
            'question.*' => 'nullable|string|max:255',
            'answer' => 'required|array',
            "answer.$default" => 'required|string',
            'answer.*' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0|unique:faqs,sort_order,' . $this->route('id'),
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'question.ar.required' => __('السؤال عربي مطلوب'),
            'answer.ar.required' => __('الاجابه عربي مطلوب'),
            'sort_order.unique' => __('الترتيب موجود'),
        ];
    }
}
