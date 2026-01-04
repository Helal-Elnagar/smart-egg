<?php

namespace Modules\Content\App\Http\Requests\Banner;

use App\Http\Requests\BasicAdminRequest;

class StoreRequest extends BasicAdminRequest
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
            'banner_ar' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'banner_en' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'link.string' => __('الرابط يجب ان يكون نص'),
            'link.max' => __('الرابط يجب الا يتجاوز 255 حرف'),
            'is_active.boolean' => __('الحالة يجب ان تكون صح او خطأ'),
            'banner_ar.required' => __('صورة البانر (عربي) مطلوبة'),
            'banner_ar.image' => __('صورة البانر (عربي) يجب ان تكون صورة'),
            'banner_ar.mimes' => __('صورة البانر (عربي) يجب ان تكون من نوع: jpeg, png, jpg, gif, svg'),
            'banner_ar.max' => __('صورة البانر (عربي) يجب الا تتجاوز 2048 كيلوبايت'),
            'banner_en.required' => __('صورة البانر (انجليزي) مطلوبة'),
            'banner_en.image' => __('صورة البانر (انجليزي) يجب ان تكون صورة'),
            'banner_en.mimes' => __('صورة البانر (انجليزي) يجب ان تكون من نوع: jpeg, png, jpg, gif, svg'),
            'banner_en.max' => __('صورة البانر (انجليزي) يجب الا تتجاوز 2048 كيلوبايت'),
        ];
    }
}
