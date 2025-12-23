<?php

namespace Modules\Blog\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'content' => $this->comment,
            'created_at' => $this->created_at,

            'user' => $this->whenLoaded('commentable', function () {
                return [
                    'id' => $this->commentable->id,
                    'name' => $this->commentable->full_name,
                    'image' => $this->commentable->getFirstMediaUrl('profile') ?: asset('dashboard-assets/images/logo.svg'),

                ];
            }),
        ];
    }
}
