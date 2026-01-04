<?php

namespace Modules\Dashboard\Http\Requests\Reason;

use App\Http\Requests\BasicAdminRequest;
use Modules\Dashboard\Enums\ReasonType;

class UpdateRequest extends BasicAdminRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'array'],
            'name.ar' => ['required', 'string', 'max:255'],
            'name.en' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:'.implode(',', ReasonType::values())],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.ar.required' => __('The name (Arabic) field is required.'),
            'name.ar.string' => __('The name (Arabic) must be a string.'),
            'name.ar.max' => __('The name (Arabic) must not be greater than 255 characters.'),
            'name.en.required' => __('The name (English) field is required.'),
            'name.en.string' => __('The name (English) must be a string.'),
            'name.en.max' => __('The name (English) must not be greater than 255 characters.'),
            'type.required' => __('The type field is required.'),
            'type.string' => __('The type must be a string.'),
            'type.in' => __('The selected type is invalid.'),
        ];
    }
}
