<?php

namespace Modules\Notification\App\Http\Requests\PushNotification;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:60'],
            'title_en' => ['required', 'string', 'max:60'],
            'message_ar' => ['required', 'string', 'max:500'],
            'message_en' => ['required', 'string', 'max:500'],
            'audience' => ['required', 'in:store,organization,supplier'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_ar.required' => __('Arabic title is required'),
            'title_en.required' => __('English title is required'),
            'message_ar.required' => __('Arabic message is required'),
            'message_en.required' => __('English message is required'),
        ];
    }
}
