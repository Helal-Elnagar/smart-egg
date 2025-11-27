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
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
