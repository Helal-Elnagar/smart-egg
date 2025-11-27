<?php

namespace Modules\Setting\App\Http\Requests\Resource;

use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray($request): array
    {
        $locale = app()->getLocale();

        $image = $locale === 'ar' 
            ? $this->banner_ar_url  
            : $this->banner_en_url;

        return [
            'id'         => $this->id,
            'link'       => $this->link,
            'image'      => $image,
            'is_active'  => (bool) $this->is_active,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
