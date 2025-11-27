<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductUpdateRequest extends BasicAdminRequest
{

    public function rules(): array
    {

        return [
            'name' => 'sometimes|array',
            'name.ar' => ['sometimes', 'required', 'string', 'max:191'],
            'name.en' => ['sometimes', 'required', 'string', 'max:191'],
            'description' => 'sometimes|array',
            'description.*' => 'sometimes|string|max:191',
            'is_active' => 'boolean',
            'image' => 'nullable|image',
            'parent_category_id' => ['sometimes', 'exists:categories,id'],
             'quantity' => ['required', 'integer', 'min:0'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'base_price' => ['sometimes', 'numeric', 'min:0'],
            'discount_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'is_refunded' => 'boolean',
        ];
    }
}


