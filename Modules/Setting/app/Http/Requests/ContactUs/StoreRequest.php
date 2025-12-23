<?php

namespace Modules\Setting\App\Http\Requests\ContactUs;

use App\Http\Requests\BasicRequest;
use Illuminate\Support\Facades\Auth;

class StoreRequest extends BasicRequest
{
    public function rules(): array
    {
        $rules = [
            'message_type' => 'required|string|max:255',
            'message_text' => 'required|string|min:10|max:1000',
            'message_address' => 'nullable|string|max:255',
            'city_id' => 'nullable|exists:cities,id',
        ];

        if (Auth::check()) {
            $rules['name'] = 'nullable|string|max:255';
            $rules['email'] = 'nullable|email|max:255';
            $rules['phone'] = 'nullable|string|max:20';
        } else {
            $rules['name'] = 'required|string|min:2|max:255';
            $rules['email'] = 'required|email|max:255';
            $rules['phone'] = 'required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:9';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'message_text.required' => __('The message text is required.'),
            'message_text.min' => __('The message text must be at least 10 characters.'),
            'message_text.max' => __('The message text must not exceed 1000 characters.'),
            'name.min' => __('The name must be at least 2 characters.'),
        ];
    }
}
