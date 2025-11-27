<?php

namespace Modules\Category\App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $default_lang = config('app.locale', 'ar');

        return [
            'name' => 'required|array',
            "name.{$default_lang}" => 'required|string|max:191',
            'name.*' => 'required|string|max:191',
            'parent_id' => 'nullable|exists:categories,id',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image',
        ];
    }
}
