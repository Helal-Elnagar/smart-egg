<?php

namespace Modules\Organiztion\App\Repositories;

use App\Repositories\ModelRepositories;
use Modules\Organiztion\App\Models\Organization;

class OrganizationRepository extends ModelRepositories
{
    public function __construct(public Organization $organization)
    {
        $this->model = $organization;
    }

    public function getByMobile(string $mobile): ?Organization
    {
        return $this->organization->where('mobile_number', $mobile)->first();
    }

    public function getByEmail(string $email): ?Organization
    {
        return $this->organization->where('email', $email)->first();
    }
}
