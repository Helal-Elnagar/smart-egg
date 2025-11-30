<?php

namespace Modules\Admin\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Modules\Admin\App\Http\Requests\Auth\AdminPerformResetRequest;
use Modules\Admin\App\Http\Requests\Auth\AdminRequest;
use Modules\Admin\App\Http\Requests\Auth\AdminSendResetOtpRequest;
use Modules\Admin\Repositories\AdminRepository;
use Modules\Admin\Services\AdminService;

class AuthController extends Controller implements HasMiddleware
{
    public function __construct(
        public AdminService $adminService,
        public AdminRepository $adminRepository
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

    public function sendResetLink(AdminSendResetOtpRequest $request)
    {
        $data = $request->validated();

        $admin = $this->adminRepository->getAdminByEmail($data['email']);
        if (! $admin) {
            noty()->error('البريد الإلكتروني غير مسجل');

            return back();
        }

        $status = Password::broker('dashboard')->sendResetLink(['email' => $admin->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return to_route('login.forgot.sent');
        }

        noty()->error('حدث خطأ أثناء إرسال الرابط، حاول مرة أخرى لاحقًا');

        return back();
    }

    public function forgotPasswordSent()
    {
        return view('admin::auth.forgot-password-sent');
    }

    public function resetPasswordForm(Request $request, string $token)
    {
        $email = $request->query('email');

        return view('admin::auth.reset-password', compact('email', 'token'));
    }

    public function resetPassword(AdminPerformResetRequest $request)
    {
        $data = $request->validated();
        $email = $data['email'];
        $token = $data['token'];

        $admin = $this->adminRepository->getAdminByEmail($email);
        if (! $admin) {
            noty()->error('البريد الإلكتروني غير مسجل');

            return back();
        }

        $status = Password::broker('dashboard')->reset(
            [
                'email' => $email,
                'token' => $token,
                'password' => $data['password'],
            ],
            function ($adminModel) use ($data) {
                $adminModel->forceFill([
                    'password' => Hash::make($data['password']),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            noty()->success('تم تحديث كلمة المرور بنجاح. يمكنك تسجيل الدخول الآن');

            return to_route('login');
        }

        noty()->error('الرمز غير صالح أو منتهي الصلاحية');

        return back();
    }
}
