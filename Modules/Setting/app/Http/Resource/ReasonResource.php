<?php

namespace Modules\Setting\App\Http\Resource;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Dashboard\Enums\ReasonType;

class ReasonResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'name'       => $this->getTranslation('name', app()->getLocale()),
            'type'       => $this->type->value,
            'type_label' => $this->type->label(),
        ];
    }
}
