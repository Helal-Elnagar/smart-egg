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


public function updateProfile(OrganizationUpdateProfileRequest $request)
{
    $org = $request->user();

    $data = $request->validated();

    // تشفير الباسورد
    if (isset($data['password'])) {
        $data['password'] = bcrypt($data['password']);
    }

    // 🛑 شيل كل الملفات يدويًا
    $fileFields = [
        'profile',
        'establishment_logo',
        'commercial_registration_image',
        'agency_document_image',
    ];

    foreach ($fileFields as $field) {
        unset($data[$field]);
    }

    // ✅ Update DB فقط
    $org->update($data);

    // 📎 Media upload
    if ($request->hasFile('profile')) {
        $org->clearMediaCollection('profile');
        $org->addMediaFromRequest('profile')->toMediaCollection('profile');
    }

    if ($request->hasFile('establishment_logo')) {
        $org->clearMediaCollection('organization_logo');
        $org->addMediaFromRequest('establishment_logo')
            ->toMediaCollection('organization_logo');
    }

    if ($request->hasFile('commercial_registration_image')) {
        $org->clearMediaCollection('organization_commercial_document');
        $org->addMediaFromRequest('commercial_registration_image')
            ->toMediaCollection('organization_commercial_document');
    }

    if ($request->hasFile('agency_document_image')) {
        $org->clearMediaCollection('organization_agency_document');
        $org->addMediaFromRequest('agency_document_image')
            ->toMediaCollection('organization_agency_document');
    }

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

    public function updateNotify(Request $request): JsonResponse
    {
        $request->validate([
            'is_notify' => 'required|boolean',
        ]);

        $org = auth()->user();
        $org->update(['is_notify' => $request->is_notify]);

        return \App\Facades\Responder::success(new OrganizationResource($org), __('Updated successfully.'));
    }
}
