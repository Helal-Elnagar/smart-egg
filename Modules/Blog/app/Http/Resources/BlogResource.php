<?php

namespace Modules\Blog\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    public function toArray($request)
    {
        $user = $request->user();
        $hasLike = false;
        $hasDislike = false;
        if ($user && $this->relationLoaded('likes')) {
            $userLike = $this->likes->first(function ($like) use ($user) {
                return $like->likeable_id == $user->id && $like->likeable_type == get_class($user);
            });
            if ($userLike) {
                $hasLike = $userLike->type === 'like';
                $hasDislike = $userLike->type === 'dislike';
            }
        }

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => strip_tags($this->description),
            'image' => $this->getFirstMediaUrl('blogs', 'large') ?: asset('storage/images/default.png'),
            'thumbnail' => $this->getFirstMediaUrl('blogs', 'thumb') ?: asset('storage/images/default.png'),
            'created_at' => $this->created_at?->toDateTimeString(),
            'has_like' => $hasLike,
            'has_dislike' => $hasDislike,
            
            'comments' => $this->whenLoaded('comments', function () {
                return CommentResource::collection($this->comments);
            }),
            'comments_count' => $this->comments_count,


            'likes' => $this->whenLoaded('likes', function () {
                return [
                    'likes' => $this->likes->where('type', 'like')->count(),
                    'dislikes' => $this->likes->where('type', 'dislike')->count(),
                ];
            }),
        ];
    }
}
