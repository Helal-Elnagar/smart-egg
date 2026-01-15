<?php

namespace Modules\Stores\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'mobile_number' => $this->mobile_number,
            'email' => $this->email,
            'account_type' => $this->account_type,
            'commercial_registration_number' => $this->commercial_registration_number,
            'registration_issue_date' => optional($this->registration_issue_date)->format('Y-m-d'),
            'registration_expiry_date' => optional($this->registration_expiry_date)->format('Y-m-d'),
            'tax_number' => $this->tax_number,
            'region_id' => (int) $this->region_id,
            'city_id' => (int) $this->city_id,
            'otp_verified' => (bool) $this->otp_verified,
            'is_notify' => (bool) $this->is_notify,
            'has_new_notifications' => method_exists($this->resource, 'unreadNotifications') ? $this->resource->unreadNotifications()->exists() : false,
            'account_status' => $this->account_status,
            'city' => [
                'name' => optional($this->city)->name,
            ],
            'region' => [
                'name' => optional($this->region)->name,
            ],
            'commercial_registration_image_url' => $this->getFirstMediaUrl('store_commercial_document'),
            'profile' => $this->getFirstMediaUrl('profile')
                ?: asset('storage/images/default.png'),

        ];
    }
}
