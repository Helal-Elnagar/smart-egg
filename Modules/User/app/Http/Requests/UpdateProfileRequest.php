<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UpdateProfileRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'sometimes|string|max:9|unique:users,phone,' . auth()->id(),
            'password' => ['sometimes', 'required_with:new_password', 'string'],
            'new_password' => 'sometimes|required_with:password|string|min:8|confirmed',
        ];
    }
}

