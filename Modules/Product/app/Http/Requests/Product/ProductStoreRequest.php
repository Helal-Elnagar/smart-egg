<?php

namespace Modules\Product\App\Http\Requests\Product;

use App\Http\Requests\BasicAdminRequest;

class ProductStoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean', 'sometimes'],
            'image' => 'nullable|image',
            'product_type' => ['required', 'in:egg,meat,organics'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_type.in' => __('Invalid product type'),
            'description.required' => __('Description is required'), 
        ];
    }
}
