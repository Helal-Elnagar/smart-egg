<?php

namespace Modules\Organiztion\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'account_type' => $this->account_type,
            'full_name' => $this->full_name,
            'mobile_number' => $this->mobile_number,
            'email' => $this->email,
            'establishment_name' => $this->establishment_name,
            'commercial_registration_number' => $this->commercial_registration_number,
            'registration_issue_date' => optional($this->registration_issue_date)->format('Y-m-d'),
            'registration_expiry_date' => optional($this->registration_expiry_date)->format('Y-m-d'),
            'tax_number' => $this->tax_number,
            'legal_agent_name' => $this->legal_agent_name,
            'region_id' => $this->region_id,
            'city_id' => $this->city_id,
            'otp_verified' => (bool) $this->otp_verified,
            'is_notify' => (bool) $this->is_notify,
            'account_status' => $this->account_status,
            'city' => [
                'id' => $this->city?->id,
                'name' => $this->city?->name,
            ],
            'region' => [
                'id' => $this->region?->id,
                'name' => $this->region?->name,
            ],
                        'has_new_notifications' => $this->unreadNotifications()->exists(),

            'establishment_logo_url' => $this->getFirstMediaUrl('organization_logo') ?: asset('storage/images/default.png'),
            'commercial_registration_image_url' => $this->getFirstMediaUrl('organization_commercial_document') ?: asset('storage/images/default.png'),
            'agency_document_image_url' => $this->getFirstMediaUrl('organization_agency_document') ?: asset('storage/images/default.png'),
            'profile' => $this->getFirstMediaUrl('profile') ?: asset('storage/images/default.png'),

        ];
    }
}
