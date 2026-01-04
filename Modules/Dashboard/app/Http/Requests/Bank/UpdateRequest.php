<?php

namespace Modules\Dashboard\App\Http\Requests\Bank;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not be greater than 255 characters.'),
            'is_active.boolean' => __('The status field must be true or false.'),
            'image.image' => __('The image must be an image.'),
            'image.max' => __('The image must not be greater than 4096 kilobytes.'),
        ];
    }
}
