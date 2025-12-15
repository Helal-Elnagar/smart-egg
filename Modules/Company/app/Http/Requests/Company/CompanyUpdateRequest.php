<?php

namespace Modules\Company\App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Company\App\Models\Company;

class CompanyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('dashboard')->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(Company::types())],
            'fees' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'company_logo' => 'nullable|image',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('This field is required'),
            'type.required' => __('This field is required'),
            'type.in' => __('Invalid value'),
            'fees.numeric' => __('Invalid number'),
        ];
    }
}
