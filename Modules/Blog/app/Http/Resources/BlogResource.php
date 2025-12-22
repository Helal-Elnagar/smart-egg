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
            'description' => strip_tags($this->description),
            'image' => $this->getFirstMediaUrl('blogs', 'large') ?: asset('dashboard-assets/images/logo.svg'),
            'thumbnail' => $this->getFirstMediaUrl('blogs', 'thumb') ?: asset('dashboard-assets/images/logo.svg'),
            'created_at' => $this->created_at?->toDateTimeString(),

            'comments' => $this->whenLoaded('comments', function () {
                return CommentResource::collection($this->comments);
            }),

            'likes' => $this->whenLoaded('likes', function () {
                return [
                    'likes' => $this->likes->where('type', 'like')->count(),
                    'dislikes' => $this->likes->where('type', 'dislike')->count(),
                ];
            }),
        ];
    }
}
