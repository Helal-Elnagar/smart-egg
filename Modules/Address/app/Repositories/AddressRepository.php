<?php

namespace Modules\Address\App\Repositories;

use App\Repositories\ModelRepositories;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Modules\Address\Models\Address;

class AddressRepository extends ModelRepositories implements AddressRepositoryInterface
{
    public function __construct(public Address $address)
    {
        /** @var Model $model */
        $model = $address;
        $this->model = $model;
    }

    public function index(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->address->newQuery();

        if (empty($filters['addressable_type']) || empty($filters['addressable_id'])) {
            $user = request()->user();
            if ($user) {
                $query->where('addressable_type', get_class($user))
                    ->where('addressable_id', (int) $user->getAuthIdentifier());
            }
        }

        if (! empty($filters['q'])) {
            $q = $filters['q'];
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%")
                    ->orWhere('receiver_name', 'like', "%$q%")
                    ->orWhere('phone', 'like', "%$q%");
            });
        }

        if (! empty($filters['addressable_type']) && ! empty($filters['addressable_id'])) {
            $query->where('addressable_type', $filters['addressable_type'])
                ->where('addressable_id', $filters['addressable_id']);
        }

        if (isset($filters['is_default'])) {
            $query->where('is_default', (bool) $filters['is_default']);
        }

        if (! empty($filters['sort_by'])) {
            $dir = $filters['sort_dir'] ?? 'desc';
            $query->orderBy($filters['sort_by'], $dir);
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function forAddressable(string $type, int $id, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $filters['addressable_type'] = $type;
        $filters['addressable_id'] = $id;

        return $this->index($filters, $perPage);
    }

    public function setDefaultFor(string $type, int $id, int $addressId): bool
    {
        $this->address->where('addressable_type', $type)
            ->where('addressable_id', $id)
            ->update(['is_default' => false]);

        return (bool) ($this->address->where('id', $addressId)
            ->where('addressable_type', $type)
            ->where('addressable_id', $id)
            ->update(['is_default' => true]));
    }

    public function find(int $id): ?Address
    {
        return $this->address->find($id);
    }

    public function findForUser(int $id, string $addressableType, int $addressableId): ?Address
    {
        return $this->address
            ->where('id', $id)
            ->where('addressable_type', $addressableType)
            ->where('addressable_id', $addressableId)
            ->first();
    }

    public function store(array $data): Address
    {
        return $this->address->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = $this->address->find($id);

        return (bool) ($model?->update($data));
    }

    public function delete(int $id): bool
    {
        $model = $this->address->find($id);

        return (bool) ($model?->delete());
    }
}
