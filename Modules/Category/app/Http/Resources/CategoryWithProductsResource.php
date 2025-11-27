<?php

namespace Modules\Category\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryWithProductsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'image' => $this->image_url,
            'is_active' => (bool) $this->is_active,
            'parent_id' => $this->when($this->parent_id, $this->parent_id),
            'parent_name' => $this->when($this->parent_id, $this->parent->name ?? ''),
            'children' => CategoryWithProductsResource::collection($this->whenLoaded('children')),
        ];
    }
}
