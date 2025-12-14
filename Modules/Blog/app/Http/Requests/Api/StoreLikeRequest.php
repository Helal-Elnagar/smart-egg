<?php

namespace Modules\Blog\App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreLikeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => 'required|in:like,dislike',
        ];
    }

    public function messages(): array
    {
        return [];
    }
}

