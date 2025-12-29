<?php

namespace Modules\Address\App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Address\Models\Address;

interface AddressRepositoryInterface
{
    public function index(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Address;

    public function findForUser(int $id, string $addressableType, int $addressableId): ?Address;

    public function store(array $data): Address;

    public function update(int $id, array $data): bool;

    public function delete(int $id): bool;

    public function forAddressable(string $type, int $id, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function setDefaultFor(string $type, int $id, int $addressId): bool;
}
