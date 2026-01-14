<?php

namespace Modules\Admin\App\Http\Requests\Admin;

use App\Http\Requests\BasicAdminRequest;
use Illuminate\Validation\Rule;

class StoreAdmin extends BasicAdminRequest
{
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:admins,email',
            ],

            'phone' => [
                'required',
                'regex:/^(05|5)[0-9]{8}$/',
                Rule::unique('admins', 'phone')->ignore($this->route('admin')),
            ],

            'country_code' => [
                'required',
                'in:+966',
            ],

            'password' => ['required', 'string', 'min:6'],

            'is_active' => ['nullable', 'boolean'],

            'role' => ['required', 'string', 'exists:roles,name'],
        ];
    }

    public function messages()
    {
        return [
            'phone.regex' => 'رقم الجوال يجب أن يكون رقم سعودي صحيح (5XXXXXXXX)',
            'country_code.in' => 'كود الدولة يجب أن يكون +966',
        ];
    }
}
