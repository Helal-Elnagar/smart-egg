<?php

namespace Modules\Content\App\Http\Requests\Page;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $default_lang = config('app.locale', 'ar');

        return [
            'title' => 'required|array',
            "title.{$default_lang}" => 'required|string|max:191',
            'title.*' => 'nullable|string|max:191',
            'content' => 'required|array',
            "content.{$default_lang}" => 'required|string',
            'content.*' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('The title field is required.'),
            'title.ar.required' => __('The title (Arabic) field is required.'),
            'title.ar.string' => __('The title (Arabic) must be a string.'),
            'title.ar.max' => __('The title (Arabic) must not be greater than 191 characters.'),
            'content.required' => __('The content field is required.'),
            'content.ar.required' => __('The content (Arabic) field is required.'),
            'content.ar.string' => __('The content (Arabic) must be a string.'),
            'is_active.boolean' => __('The status field must be true or false.'),
        ];
    }
}
