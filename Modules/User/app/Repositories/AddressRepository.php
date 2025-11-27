<?php

namespace Modules\User\Repositories;

use App\Repositories\ModelRepositories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\User\Models\Address;

class AddressRepository extends ModelRepositories
{
    public function __construct(public Address $address)
    {
        $this->model = $address;
    }

    public function listForUser(int $userId): LengthAwarePaginator
    {
        return $this->address->where('user_id', $userId)->paginate(10);
    }

    public function findForUser(int $userId, int $id): ?Address
    {
        return $this->address->where('user_id', $userId)->find($id);
    }

    public function deleteForUser(int $userId, int $id): bool
    {
        $model = $this->address->where('user_id', $userId)->find($id);

        return (bool) ($model?->delete());
    }

    public function updateForUser(int $userId, int $id, array $data): bool
    {
        $model = $this->address->where('user_id', $userId)->find($id);

        return (bool) ($model?->update($data));
    }

    public function clearDefaultForUser(int $userId): int
    {
        return $this->address->where('user_id', $userId)->update(['is_default' => false]);
    }
}
