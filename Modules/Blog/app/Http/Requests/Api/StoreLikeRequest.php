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
            'type' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [];
    }
}
