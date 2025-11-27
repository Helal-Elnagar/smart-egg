<?php

namespace Modules\User\App\Http\Requests;

use App\Http\Requests\BasicRequest;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends BasicRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email",
            'country_code' => 'required|string',
            'phone' => 'required|string|min:9|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'region_id' => 'required|int|exists:regions,id',
            'city_id' => 'required|int|exists:cities,id',
            'district_id' => 'required|int|exists:districts,id',
            'type' => 'required|string|in:delivery,client'        
        ];
    }
}


