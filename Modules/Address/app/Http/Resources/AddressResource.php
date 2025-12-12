<?php

namespace Modules\Address\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'receiver_name' => $this->receiver_name,
            'phone' => $this->phone,
            'lat' => $this->lat,
            'lang' => $this->lang,
            'description' => $this->description,
            'is_default' => (bool) $this->is_default,
            'addressable_type' => $this->addressable_type,
            'addressable_id' => $this->addressable_id,
            'created_at' => optional($this->created_at)->toDateTimeString(),
        ];
    }
}
