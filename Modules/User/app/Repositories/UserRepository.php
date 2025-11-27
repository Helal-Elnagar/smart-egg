<?php

namespace Modules\User\Repositories;

use App\Models\User;
use App\Repositories\ModelRepositories;

class UserRepository extends ModelRepositories
{
    public function __construct(public User $user)
    {
        $this->model = $user;
    }

    public function getUserByPhone(string $phone): ?User
    {
        return $this->user->where('phone', $phone)->first();
    }

    public function activeUser(string $phone): bool
    {
        return (bool) ($this->getUserByPhone($phone)?->update([
            'is_active' => true,
        ]));
    }
}
