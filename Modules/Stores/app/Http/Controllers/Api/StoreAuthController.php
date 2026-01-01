<?php

namespace Modules\Stores\App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Modules\Stores\App\Services\StoreService;
use Modules\Stores\App\Http\Resources\StoreResource;
use Modules\Stores\App\Http\Requests\Api\StoreLoginRequest;
use Modules\Stores\App\Http\Requests\Api\StoreRegisterRequest;
use Modules\Stores\App\Http\Requests\Api\StoreResendOtpRequest;
use Modules\Stores\App\Http\Requests\Api\StoreVerifyOtpRequest;
use Modules\Stores\App\Http\Requests\Api\StoreUpdateProfileRequest;
use Modules\Stores\App\Http\Requests\Api\StoreUpdatePasswordRequest;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;

class StoreAuthController extends Controller
{
    public function __construct(public StoreService $service) {}

    public function register(StoreRegisterRequest $request): JsonResponse
    {
        return $this->service->register($request->validated());
    }

    public function verifyOtp(StoreVerifyOtpRequest $request): JsonResponse
    {
        return $this->service->verifyOtp($request->validated());
    }

    public function resendOtp(StoreResendOtpRequest $request): JsonResponse
    {
        $mobile = $request->validated()['mobile_number'];

        return $this->service->resendOtp($mobile);
    }

    public function login(StoreLoginRequest $request): JsonResponse
    {
        return $this->service->login($request->validated());
    }

    /**
     * Logout store.
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        return $this->service->logout();
    }

    public function profile(): JsonResponse
    {
        $store = request()->user();

        return \App\Facades\Responder::success(new StoreResource($store));
    }

    public function updateProfile(StoreUpdateProfileRequest $request): JsonResponse
    {
        $data = $request->validated();

        /** @var \Modules\Stores\App\Models\Store $store */
        $store = request()->user();
        $data = $request->validated();

      $data = Arr::except(
        $request->validated(),
        ['commercial_registration_image', 'profile']
    );
        $store->update($data);

        return \App\Facades\Responder::success(new StoreResource($store));
    }
    public function updatePassword(StoreUpdatePasswordRequest $request)
{
    $user = auth()->user();

    $user->update([
        'password' => Hash::make($request->password),
    ]);

     return \App\Facades\Responder::success([], ['message' => __('apis.updated')]);

}

    public function deleteAccount(): JsonResponse
    {
        return $this->service->deleteAccount(auth()->user());
    }

    public function updateNotify(Request $request): JsonResponse
    {
        $request->validate([
            'is_notify' => 'required|boolean',
        ]);

        $store = auth()->user();
        $store->update(['is_notify' => $request->is_notify]);

        return \App\Facades\Responder::success(new StoreResource($store), __('Updated successfully.'));
    }
}
