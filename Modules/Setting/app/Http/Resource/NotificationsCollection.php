<?php

namespace Modules\Setting\App\Http\Resource;

use App\Traits\PaginationTrait;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\Setting\App\Http\Resource\NotificationsResource;

class NotificationsCollection extends ResourceCollection
{
    use PaginationTrait;

    public function toArray($request)
    {
        return [
            'pagination' => $this->paginationModel($this),
            'data' => NotificationsResource::collection($this->collection),
        ];

    }
}
