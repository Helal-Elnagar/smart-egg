<?php

namespace Modules\Address\App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Modules\Address\App\Repositories\AddressRepositoryInterface;
use Modules\Address\Models\Address;

class AddressService
{
    public function __construct(public AddressRepositoryInterface $repo) {}

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $user = request()->user();
        return $this->repo->forAddressable(get_class($user), (int) $user->getAuthIdentifier(), $filters, $perPage);
    }

    public function get(int $id): ?Address
    {
        return $this->repo->find($id);
    }

    public function create(array $data): Address
    {
        return DB::transaction(function () use ($data) {
            $user = request()->user();
            if ($user) {
                $data['addressable_type'] = get_class($user);
                $data['addressable_id'] = (int) $user->getAuthIdentifier();
            }
            $address = $this->repo->store($data);

            if (! empty($data['is_default'])) {
                $this->repo->setDefaultFor($address->addressable_type, $address->addressable_id, $address->id);
            }

            return $address;
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $ok = $this->repo->update($id, $data);

            if ($ok && ! empty($data['is_default'])) {
                $address = $this->repo->find($id);
                if ($address) {
                    $this->repo->setDefaultFor($address->addressable_type, $address->addressable_id, $address->id);
                }
            }

            return (bool) $ok;
        });
    }

    public function delete(int $id): bool
    {
        return (bool) $this->repo->delete($id);
    }
}
