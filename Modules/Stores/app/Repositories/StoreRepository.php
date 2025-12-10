<?php

namespace Modules\Stores\App\Repositories;

use App\Repositories\ModelRepositories;
use Modules\Stores\App\Models\Store;

class StoreRepository extends ModelRepositories
{
    public function __construct(public Store $store)
    {
        $this->model = $store;
    }

    public function getByMobile(string $mobile): ?Store
    {
        return $this->store->where('mobile_number', $mobile)->first();
    }

    public function getByEmail(string $email): ?Store
    {
        return $this->store->where('email', $email)->first();
    }
}
