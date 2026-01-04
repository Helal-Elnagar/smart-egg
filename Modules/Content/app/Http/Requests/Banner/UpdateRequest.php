<?php

namespace Modules\Content\App\Http\Requests\Banner;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'link' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'banner_ar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'banner_en' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'link.string' => __('الرابط يجب ان يكون نص'),
            'link.max' => __('الرابط يجب الا يتجاوز 255 حرف'),
            'is_active.boolean' => __('الحالة يجب ان تكون صح او خطأ'),
            'banner_ar.image' => __('صورة البانر (عربي) يجب ان تكون صورة'),
            'banner_ar.mimes' => __('صورة البانر (عربي) يجب ان تكون من نوع: jpeg, png, jpg, gif, svg'),
            'banner_ar.max' => __('صورة البانر (عربي) يجب الا تتجاوز 2048 كيلوبايت'),
            'banner_en.image' => __('صورة البانر (انجليزي) يجب ان تكون صورة'),
            'banner_en.mimes' => __('صورة البانر (انجليزي) يجب ان تكون من نوع: jpeg, png, jpg, gif, svg'),
            'banner_en.max' => __('صورة البانر (انجليزي) يجب الا تتجاوز 2048 كيلوبايت'),
        ];
    }
}
