<?php

namespace Modules\Stores\App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\Stores\App\Services\StoreService;
use Modules\Stores\Http\Requests\Api\VerifyResetOtp;
use Modules\Stores\App\Http\Requests\Api\StoreResetPasswordRequest;
use Modules\Stores\App\Http\Requests\Api\StoreSendResetPasswordRequest;

class StoreResetPasswordController extends Controller
{
    public function __construct(public StoreService $service) {}

    public function sendResetPassword(StoreSendResetPasswordRequest $request): JsonResponse
    {
        return $this->service->sendResetPasswordOtp($request->validated());
    }


       public function verifyOtp(VerifyResetOtp $request): JsonResponse
    {
        return $this->service->verifyResetPasswordOtp($request->validated());
    }

    public function resetPassword(StoreResetPasswordRequest $request): JsonResponse
    {
        return $this->service->resetPasswordWhenLogout($request->validated());
    }
}
