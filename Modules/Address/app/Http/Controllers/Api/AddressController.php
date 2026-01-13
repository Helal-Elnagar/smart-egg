<?php

namespace Modules\Address\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Address\App\Http\Requests\StoreAddressRequest;
use Modules\Address\App\Http\Requests\UpdateAddressRequest;
use Modules\Address\App\Http\Resources\AddressResource;
use Modules\Address\App\Services\AddressService;
use Illuminate\Support\Facades\Gate;
use Modules\Address\Models\Address;

class AddressController extends Controller
{
    public function __construct(public AddressService $service) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $items = $this->service->list($request->all(), (int) ($request->get('per_page', 15)));

        return Responder::success(AddressResource::collection($items));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(StoreAddressRequest $request): JsonResponse
    {
        Gate::authorize('create', Address::class);
        $address = $this->service->create($request->validated());

        return Responder::success(new AddressResource($address), [], 201);
    }

    /**
     * Show the specified resource.
     */
    public function show($id): JsonResponse
    {
        $address = $this->service->get((int) $id);
        if (! $address) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        Gate::authorize('view', $address);

        return Responder::success(new AddressResource($address));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function update(UpdateAddressRequest $request, $id): JsonResponse
    {
        $address = $this->service->get((int) $id);
        if (! $address) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        Gate::authorize('update', $address);

        $ok = $this->service->update((int) $id, $request->validated());
        if (! $ok) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        $address = $this->service->get((int) $id);

        return Responder::success(new AddressResource($address));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        $address = $this->service->get((int) $id);
        if (! $address) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        Gate::authorize('delete', $address);

        try {
            $ok = $this->service->delete((int) $id);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 400);
        }

        return $ok
            ? Responder::success([])
            : Responder::error(__('Item Not Found'), [], 404);
    }
}
