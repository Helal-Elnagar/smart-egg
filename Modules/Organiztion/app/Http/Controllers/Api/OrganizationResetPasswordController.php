<?php

namespace Modules\Organiztion\App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\Organiztion\App\Services\OrganizationService;
use Modules\Organiztion\App\Http\Requests\Api\VerifyResetOtp;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationResetPasswordRequest;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationSendResetPasswordRequest;

class OrganizationResetPasswordController extends Controller
{
    public function __construct(public OrganizationService $service) {}

    /**
     * POST `/api/organization/send-reset-password`
     */
    public function sendResetPassword(OrganizationSendResetPasswordRequest $request): JsonResponse
    {
        return $this->service->sendResetPasswordOtp($request->validated());
    }

    
       public function verifyOtp(VerifyResetOtp $request): JsonResponse
    {
        return $this->service->verifyResetPasswordOtp($request->validated());
    }

    /**
     * POST `/api/organization/reset-password`
     */
    public function resetPassword(OrganizationResetPasswordRequest $request): JsonResponse
    {
        return $this->service->resetPasswordWhenLogout($request->validated());
    }
}
