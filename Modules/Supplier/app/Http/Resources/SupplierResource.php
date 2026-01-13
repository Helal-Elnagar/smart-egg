<?php

namespace Modules\Supplier\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SupplierResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'account_type' => __($this->account_type),
            'review_status' => $this->review_status,
            'is_active' => (bool) $this->is_active,
            'logo_url' => $this->image_url,
            'commercial_registration_number' => $this->commercial_registration_number,
            'avg_rating' => $this->avg_rating,
        ];
    }
}
