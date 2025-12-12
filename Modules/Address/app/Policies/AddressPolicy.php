<?php

namespace Modules\Address\App\Policies;

use App\Models\User;
use Modules\Address\Models\Address;

class AddressPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Address $address): bool
    {
        return true;
    }

    public function create(?User $user): bool
    {
        return true;
    }

    public function update(?User $user, Address $address): bool
    {
        return true;
    }

    public function delete(?User $user, Address $address): bool
    {
        return true;
    }
}
