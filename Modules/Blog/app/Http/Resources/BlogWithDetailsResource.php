<?php

namespace Modules\Blog\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogWithDetailsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            // 'author'      => [
            //     'id'   => $this->author?->id,
            //     'name' => $this->author?->name,
            // ],
            'comments_count' => $this->comments->count(),
            'likes_count'    => $this->likes->count(),
            'created_at'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
