<?php

namespace Modules\Company\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'fees' => (float) $this->fees,
            'is_active' => (bool) $this->is_active,
            'image_url' => $this->image_url, // Using the accessor defined in model
        ];
    }
}
