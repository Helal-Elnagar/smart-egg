<?php

namespace Modules\Organiztion\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

use Modules\Organiztion\App\Http\Requests\Api\OrganizationLoginRequest;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationRegisterRequest;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationResendOtpRequest;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationUpdateProfileRequest;
use Modules\Organiztion\App\Http\Requests\Api\OrganizationVerifyOtpRequest;
use Modules\Organiztion\App\Http\Requests\Api\UpdatePasswordRequest;
use Modules\Organiztion\App\Http\Resources\OrganizationResource;
use Modules\Organiztion\App\Services\OrganizationService;
use Illuminate\Http\Request;

class OrganizationAuthController extends Controller
{
    public function __construct(public OrganizationService $service) {}

    /**
     * POST `/api/organization/register`
     */
    public function register(OrganizationRegisterRequest $request): JsonResponse
    {
        return $this->service->register($request->validated());
    }

    /**
     * POST `/api/organization/verify-otp`
     */
    public function verifyOtp(OrganizationVerifyOtpRequest $request): JsonResponse
    {
        return $this->service->verifyOtp($request->validated());
    }

    /**
     * POST `/api/organization/resend-otp`
     */
    public function resendOtp(OrganizationResendOtpRequest $request): JsonResponse
    {
        $mobile = $request->validated()['mobile_number'];

        return $this->service->resendOtp($mobile);
    }

    /**
     * POST `/api/organization/login`
     */
    public function login(OrganizationLoginRequest $request): JsonResponse
    {
        return $this->service->login($request->validated());
    }

    /**
     * POST `/api/organization/logout`
     */
    public function logout(): JsonResponse
    {
        return $this->service->logout();
    }

    /**
     * GET `/api/organization/profile`
     */
    public function profile(): JsonResponse
    {
        $org = request()->user();

        return \App\Facades\Responder::success(new OrganizationResource($org));
    }

    /**
     * PUT `/api/organization/profile`
     */
    public function updateProfile(OrganizationUpdateProfileRequest $request): JsonResponse
    {

        /** @var \Modules\Organiztion\App\Models\Organization $org */
        $org = request()->user();
        $data = $request->validated();


        // Refresh the model to get the updated media relationships and URLs
        $org->refresh();

        return \App\Facades\Responder::success(new OrganizationResource($org));
    }

public function updatePassword(UpdatePasswordRequest $request)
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

 public function topRatedSuppliers(Request $request): JsonResponse
 {
     $limit = (int) ($request->input('limit', 20));
 
     return $this->service->topRatedSuppliers($limit);
 }
}
