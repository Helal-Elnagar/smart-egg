<?php

namespace Modules\User\Services;

use App\Facades\Responder;
use App\Traits\ApiResponseTrait;

use Illuminate\Http\JsonResponse;
use Modules\User\Repositories\AddressRepository;
use Modules\User\Transformers\AddressResource;

class AddressService
{
    public function __construct(public AddressRepository $addressRepository) {}


    public function AuthIndex(): JsonResponse
    {
        $address = AddressResource::collection(
            $this->addressRepository->listForUser(auth()->id())
        );

        return Responder::success($address,);

    }

    public function AuthShow(int $id): JsonResponse
    {
        $show = $this->addressRepository->findForUser(auth()->id(), $id);

        if (! $show) {

            return Responder::error(__('apis.not_found'), [], 404);
        }

        return Responder::success(new AddressResource($show));
    }

    public function store(array $data): JsonResponse
    {
        $userId = (int) auth()->id();

        if (($data['is_default'] ?? false) === true) {
            $this->addressRepository->clearDefaultForUser($userId);
        }

        $this->addressRepository->store([
            'user_id' => $userId,
            ...$data,
        ]);

        return Responder::success([], [], 201);
    }

    public function AuthUpdate(int $id, array $data): JsonResponse
    {
        $update = $this->addressRepository->updateForUser(auth()->id(), $id, $data);

        return $update
            ? Responder::success([])
            : Responder::error(__('apis.not_found'), [], 404);
    }

    public function AuthDelete(int $id): JsonResponse
    {
        $delete = $this->addressRepository->deleteForUser(auth()->id(), $id);

        return $delete
            ? Responder::success([])
            : Responder::error(__('apis.not_found'), [], 404);
    }
}
