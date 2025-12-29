<?php

namespace Modules\Address\App\Policies;

use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Address\Models\Address;

class AddressPolicy
{
    public function viewAny(?Authenticatable $user): bool
    {
        return $user !== null;
    }

    public function view(?Authenticatable $user, Address $address): bool
    {
        if ($user === null) {
            return false;
        }

        return get_class($user) === $address->addressable_type
            && (int) $user->getAuthIdentifier() === (int) $address->addressable_id;
    }

    public function create(?Authenticatable $user): bool
    {
        return $user !== null;
    }

    public function update(?Authenticatable $user, Address $address): bool
    {
        return $this->view($user, $address);
    }

    public function delete(?Authenticatable $user, Address $address): bool
    {
        return $this->view($user, $address);
    }
}
