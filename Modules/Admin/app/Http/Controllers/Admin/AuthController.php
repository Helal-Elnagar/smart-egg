<?php

namespace Modules\Admin\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Notifications\AdminResetPasswordOtp;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\App\Http\Requests\Auth\AdminPerformResetRequest;
use Modules\Admin\App\Http\Requests\Auth\AdminRequest;
use Modules\Admin\App\Http\Requests\Auth\AdminSendResetOtpRequest;
use Modules\Admin\App\Http\Requests\Auth\AdminVerifyOtpRequest;
use Modules\Admin\Repositories\AdminOtpRepository;
use Modules\Admin\Repositories\AdminRepository;
use Modules\Admin\Services\AdminService;

class AuthController extends Controller implements HasMiddleware
{
    public function __construct(
        public AdminService $adminService,
        public AdminRepository $adminRepository,
        public AdminOtpRepository $adminOtpRepository
    ) {}

    public static function Middleware()
    {
        return [
            new Middleware(['guest'], ['index', 'store']),
            new Middleware(['auth:dashboard'], ['destroy']),
        ];
    }

    public function index()
    {
        return view('admin::auth.login');
    }

    public function store(AdminRequest $request)
    {
        return $this->adminService->loginAdmin($request->validated());
    }

    public function destroy($id)
    {
        return $this->adminService->logoutAdmin();
    }

    public function forgotPassword()
    {
        return view('admin::auth.forgot-password');
    }

    public function sendResetOtp(AdminSendResetOtpRequest $request)
    {
        $data = $request->validated();

        $admin = $this->adminRepository->getAdminByEmail($data['email']);
        if (! $admin) {
            noty()->error('البريد الإلكتروني غير مسجل');

            return back();
        }

        $this->adminOtpRepository->deleteOtpByAdmin($admin->id);
        $code = (string) random_int(100000, 999999);
        $otp = $this->adminOtpRepository->createForAdmin($admin->id, $code);
        $admin->notify(new AdminResetPasswordOtp($otp));

        session([
            'otp_last_sent_at' => now(),
            'otp_last_sent_email' => $admin->email,
        ]);

        noty()->success('تم إرسال رمز التحقق إلى بريدك الإلكتروني');

        return to_route('login.verify', ['email' => $admin->email]);
    }

    public function verifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        $lastSentAt = session('otp_last_sent_at');
        $lastSentEmail = session('otp_last_sent_email');
        $resendWaitSeconds = 0;
        if ($lastSentAt && $lastSentEmail === $email) {
            try {
                $elapsed = now()->diffInSeconds($lastSentAt);
                $resendWaitSeconds = max(0, 120 - $elapsed);
            } catch (\Throwable $e) {
                $resendWaitSeconds = 0;
            }
        }

        return view('admin::auth.verify-otp', compact('email', 'resendWaitSeconds'));
    }

    public function verifyOtp(AdminVerifyOtpRequest $request)
    {
        $data = $request->validated();
        $admin = $this->adminRepository->getAdminByEmail($data['email']);
        if (! $admin) {
            noty()->error('البريد الإلكتروني غير مسجل');

            return back();
        }

        $lastOtp = $this->adminOtpRepository->getLastOtpByAdmin($admin->id);
        if (! $lastOtp) {
            noty()->error('لا يوجد رمز تحقق. يرجى طلب رمز جديد');

            return back();
        }

        if (now()->gt($lastOtp->expired_at)) {
            noty()->error('انتهت صلاحية الرمز. يرجى طلب رمز جديد');

            return back();
        }

        if (! $this->adminOtpRepository->checkMatch($admin->id, $data['otp'])) {
            $this->adminOtpRepository->decrement($lastOtp->id);
            noty()->error('الرمز غير صحيح');

            return back();
        }

        session([
            'password_reset_email' => $admin->email,
            'password_reset_verified' => true,
        ]);

        noty()->success('تم التحقق من الرمز، يمكنك الآن تحديث كلمة المرور');

        return to_route('login.reset');
    }

    public function resetPasswordForm(Request $request)
    {
        $email = session('password_reset_email');
        $verified = session('password_reset_verified', false);
        if (! $verified || ! $email) {
            noty()->error('يرجى التحقق من الرمز أولاً');

            return to_route('login.verify', ['email' => $request->query('email', $email)]);
        }

        return view('admin::auth.reset-password', compact('email'));
    }

    public function resetPassword(AdminPerformResetRequest $request)
    {
        $data = $request->validated();
        $email = session('password_reset_email');
        $verified = session('password_reset_verified', false);
        if (! $verified || ! $email) {
            noty()->error('يرجى التحقق من الرمز أولاً');

            return to_route('login.verify');
        }

        $admin = $this->adminRepository->getAdminByEmail($email);
        if (! $admin) {
            noty()->error('البريد الإلكتروني غير مسجل');

            return to_route('login.verify');
        }

        $admin->update(['password' => Hash::make($data['password'])]);
        $this->adminOtpRepository->deleteOtpByAdmin($admin->id);
        session()->forget(['password_reset_email', 'password_reset_verified', 'otp_last_sent_at', 'otp_last_sent_email']);
        noty()->success('تم تحديث كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن');

        return to_route('login');
    }
}
