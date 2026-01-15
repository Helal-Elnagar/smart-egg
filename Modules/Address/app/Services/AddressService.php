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
        $token = $user?->currentAccessToken();
        $type = $token?->tokenable_type ?? get_class($user);
        $id = (int) ($token?->tokenable_id ?? (int) $user->getAuthIdentifier());

        return $this->repo->forAddressable($type, $id, $filters, $perPage);
    }

    public function get(int $id): ?Address
    {
        $user = request()->user();
        $token = $user?->currentAccessToken();
        $type = $token?->tokenable_type ?? get_class($user);
        $uid = (int) ($token?->tokenable_id ?? (int) $user->getAuthIdentifier());

        return $this->repo->findForUser($id, $type, $uid);
    }

    public function create(array $data): Address
    {
        return DB::transaction(function () use ($data) {
            $user = request()->user();
            $token = $user?->currentAccessToken();
            if ($user) {
                $data['addressable_type'] = $token?->tokenable_type ?? get_class($user);
                $data['addressable_id'] = (int) ($token?->tokenable_id ?? (int) $user->getAuthIdentifier());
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
            $user = request()->user();
            $token = $user?->currentAccessToken();
            $type = $token?->tokenable_type ?? get_class($user);
            $uid = (int) ($token?->tokenable_id ?? (int) $user->getAuthIdentifier());
            $address = $this->repo->findForUser($id, $type, $uid);
            if (! $address) {
                return false;
            }

            $ok = $this->repo->update($id, $data);

            if ($ok && ! empty($data['is_default'])) {
                $this->repo->setDefaultFor($address->addressable_type, $address->addressable_id, $address->id);
            }

            return (bool) $ok;
        });
    }

    public function delete(int $id): bool
    {
        $user = request()->user();
        $token = $user?->currentAccessToken();
        $type = $token?->tokenable_type ?? get_class($user);
        $uid = (int) ($token?->tokenable_id ?? (int) $user->getAuthIdentifier());
        $address = $this->repo->findForUser($id, $type, $uid);
        if (! $address) {
            return false;
        }

        if (\Modules\Auction\Models\Auction::where('address_id', $id)->exists() || \Modules\Order\Models\Order::where('address_id', $id)->exists()) {
            throw new \Exception(__('This address cannot be deleted because it is associated with an order or auction.'));
        }

        return (bool) $this->repo->delete($id);
    }
}
