<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;

class ProductUpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {

        return [
            'name' => ['sometimes', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean', 'sometimes'],
            'image' => 'nullable|image',
            'product_type' => ['sometimes', 'in:egg,meat,organics'],
        ];
    }

    public function messages()
    {
        return [
            'product_type.in' => __('Invalid product type'),
            'description.required' => __('Description is required'), 
        ];
    }
}
