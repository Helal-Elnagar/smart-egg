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
            'title.required' => __('العنوان مطلوب'),
            'title.string' => __('The title must be a string.'),
            'title.max' => __('The title must not be greater than 255 characters.'),
            'description.required' => __('الوصف مطلوب'),
            'description.string' => __('The description must be a string.'),
            'is_active.boolean' => __('The status field must be true or false.'),
            'image.image' => __('The image must be an image.'),
            'image.mimes' => __('The image must be a file of type: jpg, png, gif.'),
            'image.max' => __('The image must not be greater than 5120 kilobytes.'),
        ];
    }
}
