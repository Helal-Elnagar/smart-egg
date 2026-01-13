<?php

namespace Modules\Content\App\Http\Requests\Page;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $default_lang = config('app.locale', 'ar');

        return [
          
            'content' => 'required|array',
            "content.{$default_lang}" => 'required|string',
            'content.*' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
          
            'content.required' => __('The content field is required.'),
            'content.ar.required' => __('The content (Arabic) field is required.'),
            'content.ar.string' => __('The content (Arabic) must be a string.'),
            'is_active.boolean' => __('The status field must be true or false.'),
        ];
    }
}
