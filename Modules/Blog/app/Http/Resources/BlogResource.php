<?php

namespace Modules\Blog\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            // 'is_active'   => $this->is_active,
            // 'author_id'   => $this->author_id,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
