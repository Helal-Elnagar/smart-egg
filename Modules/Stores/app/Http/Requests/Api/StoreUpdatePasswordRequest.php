<?php

namespace Modules\Stores\App\Http\Requests\Api;

use App\Http\Requests\BasicRequest;
use Illuminate\Support\Facades\Hash;

class StoreUpdatePasswordRequest extends BasicRequest
{
    public function rules()
    {
        return [
            'password' => 'required|min:6|max:100|confirmed',
            'old_password' => 'required|min:6|max:100',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if old password is correct
            if ($this->has('old_password') && ! Hash::check($this->old_password, auth()->user()->password)) {
                $validator->errors()->add('old_password', __('incorrect_old_pass'));
            }

            // Check if new password is the same as old password
            if ($this->has('old_password') && $this->has('password') && Hash::check($this->password, auth()->user()->password)) {
                $validator->errors()->add('password', __('same_password'));
            }
        });
    }

    public function messages(): array
    {
        return [
            'password.required' => __('password_required'),
            'password.min' => __('password_min'),
            'password.max' => __('password_max'),
            'password.confirmed' => __('password_confirmed'),
            'old_password.required' => __('old_password_required'),
            'old_password.min' => __('old_password_min'),
            'old_password.max' => __('old_password_max'),
            'old_password.incorrect_old_pass' => __('incorrect_old_pass'),
            'password.same_password' => __('same_password'),
        ];
    }
}
