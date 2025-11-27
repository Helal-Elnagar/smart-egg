<?php

namespace Modules\Content\App\Http\Requests\Page;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        $default_lang = config('app.locale', 'ar');

        return [
            'title' => 'required|array',
            "title.{$default_lang}" => 'required|string|max:191',
            'title.*' => 'nullable|string|max:191',
            'content' => 'required|array',
            "content.{$default_lang}" => 'required|string',
            'content.*' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ];
    }
}
