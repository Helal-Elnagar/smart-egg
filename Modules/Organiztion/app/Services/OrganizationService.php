<?php

namespace Modules\Organiztion\App\Services;

use App\Facades\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Organiztion\App\Http\Resources\OrganizationResource;
use Modules\Organiztion\App\Repositories\OrganizationRepository;
use Modules\Supplier\App\Http\Resources\SupplierResource;
use Modules\Supplier\App\Models\Supplier;

class OrganizationService
{
    public function __construct(
        public OrganizationRepository $repository,
        public OrderNotificationService $notificationService
    ) {}

    public function register(array $data): JsonResponse
    {
        foreach ([
            'establishment_logo',
            'commercial_registration_image',
            'agency_document_image',
        ] as $mediaField) {
            unset($data[$mediaField]);
        }

        $data['password'] = Hash::make($data['password']);
        $data['account_status'] = 'pending';

        $organization = $this->repository->store($data);

        $organization->generateAndSendOtp();

        $this->notificationService->notifyNewOrganization($organization);

        return Responder::success(new \Modules\Organiztion\App\Http\Resources\OrganizationResource($organization), __('تم إرسال الكود بنجاح'), 201);
    }

    public function verifyOtp(array $data): JsonResponse
    {
        $org = $this->repository->getByMobile($data['mobile_number']);

        if (! $org) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        if (! $org->verifyAndDeleteOtp($data['otp'])) {
            return Responder::error(__('Invalid OTP code.'), [], 422);
        }

        $org->update(['otp_verified' => true]);

        return Responder::success(__('OTP_verified_successfully'));
    }

    public function resendOtp(string $mobile): JsonResponse
    {
        $org = $this->repository->getByMobile($mobile);
        if (! $org) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        try {
            $org->resendOtp();
        } catch (\Exception $e) {
            return Responder::error(__('تعديت الحد الأقصى اليومي لإعادة إرسال كود التفعيل'), [], 404);
        }

        return Responder::success(__('OTP sent successfully.'));
    }

    public function sendResetPasswordOtp(array $data): JsonResponse
    {
        $org = $this->repository->getByMobile($data['mobile_number']);

        if (! $org) {
            return Responder::error(__('Item Not Found'), [], 404);
        }

        $org->generateAndSendOtp();

        return Responder::success(__('OTP sent successfully.'));
    }

    public function verifyResetPasswordOtp(array $data): JsonResponse
    {
        $user = $this->repository->getByMobile($data['mobile_number']);

        if (! $user) {
            return Responder::error(__('Not Found'), [], 404);
        }

        if (! $user->verifyAndMarkOtp($data['otp'])) {
            return Responder::error('The provided OTP does not match this phone number.', [], 422);
        }

        return Responder::success(__('OTP_verified_successfully'));
    }

    public function deleteAccount($organization): JsonResponse
    {
        $prefix = 'deleted_'.time().'_';

        $organization->update([
            'email' => $prefix.$organization->email,
            'mobile_number' => $prefix.$organization->mobile_number,
            'commercial_registration_number' => $prefix.$organization->commercial_registration_number,
            'tax_number' => $prefix.$organization->tax_number,
        ]);

        $organization->tokens()->delete();
        $organization->delete();

        return Responder::success(__('Account deleted successfully'));
    }

    public function resetPasswordWhenLogout(array $data): JsonResponse
    {
        $user = $this->repository->getByMobile($data['mobile_number']);

        if (! $user) {
            return Responder::error(__('Not Found'), [], 404);
        }

        if (! $user->isOtpVerified()) {
            return Responder::error('Please verify your OTP first.', [], 422);
        }

        if (Hash::check($data['password'], $user->password)) {
            return Responder::error(__('New password cannot be the same as the old password.'), [], 422);
        }

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        $user->deleteOtp();

        return Responder::success(__('Password reset successfully'));
    }

    public function login(array $credentials): JsonResponse
    {
        $org = $this->repository->getByMobile($credentials['mobile_number']);
        if (! $org) {
            return Responder::error(
                __('البيانات المدخلة غير متطابقة مع البيانات المسجلة لدينا'),
                [],
                403
            );
        }

        if (! $org->otp_verified) {
            return Responder::error(__('Your account is not verified yet.'), [], 413);
        }

        if ($org->account_status == 'pending') {
            return Responder::error(__('Your account is pending approval.'), [], 403);
        }

        if ($org->account_status == 'rejected') {
            return Responder::error(__('Your account Has Been Rejected.'), [], 403);
        }

        if (! $org->is_active) {
            return Responder::error(__('Your account has been suspended by the administration.'), [], 403);
        }

        if (! Hash::check($credentials['password'], $org->password)) {
            return Responder::error(
                __('البيانات المدخلة غير متطابقة مع البيانات المسجلة لدينا'),
                [],
                403
            );
        }

        $token = $org->createToken('device');

        return Responder::success([
            'token' => $token->plainTextToken,
            'organization' => new OrganizationResource($org),
        ]);
    }

    public function logout(): JsonResponse
    {
        request()->user()->currentAccessToken()->delete();

        return Responder::success(__('Logged out successfully'));
    }

    public function updateStatus(int $id, string $status): bool
    {
        return (bool) ($this->repository->update($id, ['account_status' => $status]));
    }

    public function topRatedSuppliers(int $limit = 20): JsonResponse
    {
        $suppliers = Supplier::query()
            ->where('is_active', true)
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->having('ratings_count', '>', 0)
            ->orderByDesc('ratings_avg_rating')
            ->orderByDesc('ratings_count')
            ->limit($limit)
            ->get();

        return Responder::success(SupplierResource::collection($suppliers));
    }
}
