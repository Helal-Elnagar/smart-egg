<?php

namespace Modules\User\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\User\App\Http\Requests\Address\StoreRequest;
use Modules\User\App\Http\Requests\Address\UpdateRequest;
use Modules\User\Services\AddressService;

class AddressController extends Controller
{
    public function __construct(public AddressService $addressService) {}

    /**
     * GET `/api/user/addresses`
     */
    public function index(): JsonResponse
    {
        return $this->addressService->AuthIndex();
    }

    /**
     * POST `/api/user/addresses`
     */
    public function store(StoreRequest $request): JsonResponse
    {
        return $this->addressService->store($request->validated());
    }

    /**
     * GET `/api/user/addresses/{address}`
     */
    public function show(int $address): JsonResponse
    {
        return $this->addressService->AuthShow($address);
    }

    /**
     * PUT `/api/user/addresses/{address}`
     */
    public function update(UpdateRequest $request, int $address): JsonResponse
    {
        return $this->addressService->AuthUpdate($address, $request->validated());
    }

    /**
     * DELETE `/api/user/addresses/{address}`
     */
    public function destroy(int $address): JsonResponse
    {
        return $this->addressService->AuthDelete($address);
    }
}
