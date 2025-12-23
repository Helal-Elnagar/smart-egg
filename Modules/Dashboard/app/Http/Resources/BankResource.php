<?php

namespace Modules\Dashboard\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BankResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'is_active' => (bool) $this->is_active,
            'image_url' => $this->image_url, // Using the accessor defined in model
        ];
    }
}
