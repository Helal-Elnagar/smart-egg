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
            'type' => ['required', 'string', 'in:' . implode(',', ReasonType::values())],
        ];
    }
}
