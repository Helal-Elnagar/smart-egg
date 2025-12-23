<?php

namespace Modules\Blog\App\Http\Requests\Blog;

use Illuminate\Foundation\Http\FormRequest;

class BlogUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('dashboard')->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,png,gif', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('This field is required'),
        ];
    }
}
