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
            'account_number' => $this->account_number,
            'branch_address' => $this->branch_address,
            'iban' => $this->iban,
            'image_url' => $this->image_url, // Using the accessor defined in model
        ];
    }
}
