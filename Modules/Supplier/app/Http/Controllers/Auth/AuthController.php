<?php

namespace Modules\Supplier\App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Modules\Order\App\Services\OrderNotificationService;
use Modules\Setting\Models\Region;
use Modules\Supplier\App\Http\Requests\Auth\RegisterStepOneRequest;
use Modules\Supplier\App\Http\Requests\Auth\RegisterStepTwoRequest;
use Modules\Supplier\App\Http\Requests\Suppliers\StoreRequest;
use Modules\Supplier\App\Models\Supplier;

class AuthController extends Controller
{
    public function __construct(protected OrderNotificationService $notificationService) {}

    protected function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (preg_match('/^5\d{8}$/', $digits)) {
            return '0'.$digits;
        }

        return $digits;
    }

    public function login()
    {
        return view('supplier::website.auth.login');
    }

    public function submitLogin(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'regex:/^0?5[0-9]{8}$/'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'password.min' => 'كلمه المرور يجب ان تكون 6 أرقام أو حروف علي الأقل',
        ]);

        if ($validator->fails()) {
            noty()->error($validator->errors()->first());

            return back()->withErrors($validator)->withInput();
        }

        $credentials = [
            'phone' => $this->normalizePhone($request->input('phone')),
            'password' => $request->input('password'),
        ];

        if (! auth()->guard('supplier')->attempt($credentials)) {
            noty()->error('البيانات المدخله غير متطابقه مع البيانات المسجله لدينا');

            return back()->withInput();
        }

        $user = auth()->guard('supplier')->user();

        if (strtolower($user->review_status) === 'pending') {
            auth()->guard('supplier')->logout();
            noty()->error(__('Your account is pending approval.'));

            return back()->withInput();
        }

        if (strtolower($user->review_status) === 'rejected') {
            auth()->guard('supplier')->logout();
            noty()->error(__('Your account Has Been Rejected.'));

            return back()->withInput();
        }

        if (! $user->is_active) {
            auth()->guard('supplier')->logout();
            noty()->error(__('Your account has been suspended by the administration'));

            return back()->withInput();
        }

        $request->session()->regenerate();

        // Save Device Token
        if ($token = $request->input('device_token')) {
            $user = auth()->guard('supplier')->user();
            $deviceToken = \App\Models\DeviceToken::where('token', $token)->first();

            if ($deviceToken) {
                $deviceToken->tokenable()->associate($user);
                $deviceToken->last_used_at = now();
                $deviceToken->save();
            } else {
                $user->deviceTokens()->create([
                    'token' => $token,
                    'platform' => 'web',
                    'last_used_at' => now(),
                ]);
            }
        }

        return redirect()->route('supplier.website.home');
    }

    public function forgetPassword()
    {
        return view('supplier::website.auth.forget-password');
    }

    public function submitForgetPassword(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'phone' => ['required', 'string', 'regex:/^0?5[0-9]{8}$/'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $normalized = $this->normalizePhone($request->input('phone'));
        $supplier = Supplier::where('phone', $normalized)->first();
        if (! $supplier) {
            return back()->withErrors(['phone' => __('لا يوجد حساب بهذا الرقم')])->withInput();
        }

        $request->session()->put('supplier.reset_phone', $supplier->phone);
        try {
            $supplier->generateAndSendOtp();
            $request->session()->put('supplier.reset_verify_id', $supplier->id);
            noty()->success(__('تم إرسال رمز التفعيل لإعادة تعيين كلمة المرور'));
        } catch (\Exception $e) {
            $message = $e->getMessage();
            if ($e instanceof \Illuminate\Http\Exceptions\HttpResponseException) {
                $data = $e->getResponse()->getData(true);
                $message = $data['message'] ?? $message;
            }
            noty()->error($message);
            $request->session()->put('supplier.reset_verify_id', $supplier->id);
        }

        return redirect()->route('supplier.auth.verification');
    }

    public function newPassword()
    {
        return view('supplier::website.auth.new-password');
    }

    public function submitNewPassword(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.min' => 'كلمه المرور يجب ان تكون 6 أرقام أو حروف علي الأقل',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $phone = $request->session()->get('supplier.reset_phone');
        $verified = $request->session()->get('supplier.reset_verified');

        if (! $phone || ! $verified) {
            return redirect()->route('supplier.auth.forget');
        }

        $supplier = Supplier::where('phone', $phone)->first();
        if (! $supplier) {
            return redirect()->route('supplier.auth.forget');
        }

        // ✅ Check if new password equals old password
        if (Hash::check($request->input('password'), $supplier->password)) {

            noty()->error(__('New password must be different from the old password.'));

            return back()
                ->withErrors([
                    'password' => __('New password must be different from the old password.'),
                ])
                ->withInput();
        }

        $supplier->update([
            'password' => Hash::make($request->input('password')),
        ]);

        $request->session()->forget([
            'supplier.reset_phone',
            'supplier.reset_code',
            'supplier.reset_verified',
        ]);

        return redirect()->route('supplier.auth.login')
            ->with('success', __('Password reset successfully'));
    }

    public function registerStepOne()
    {
        return view('supplier::website.auth.register-1');
    }

    public function submitRegisterStepOne(RegisterStepOneRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->session()->put('supplier.register', $data);

        noty()->success(__('تم حفظ بيانات الحساب الأساسية'));

        return redirect()->route('supplier.auth.register.step2');
    }

    public function registerStepTwo()
    {
        $stepOne = session('supplier.register', []);
        $regions = Region::query()->orderBy('name')->get();

        return view('supplier::website.auth.register-2', compact('stepOne', 'regions'));
    }

    public function submitRegisterStepTwo(RegisterStepTwoRequest $request): RedirectResponse
    {
        $stepOne = $request->session()->get('supplier.register', []);

        $data = array_merge($stepOne, $request->validated());

        $storeRequest = new StoreRequest;
        $validator = Validator::make($data, $storeRequest->rules(), $storeRequest->messages(), $storeRequest->attributes());

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        if (isset($validated['phone'])) {
            $validated['phone'] = $this->normalizePhone($validated['phone']);
        }

        $mediaFields = [
            'logo',
            'commercial_document',
            'tax_certificate_image',
            'municipality_license_image',
            'phone_ownership_image',
        ];

        foreach ($mediaFields as $mediaField) {
            unset($validated[$mediaField]);
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['review_status'] = 'Pending';
        $validated['is_active'] = isset($validated['is_active']) ? (bool) $validated['is_active'] : false;

        $supplier = Supplier::create($validated);

        $this->notificationService->notifyNewSupplier($supplier);

        $request->session()->forget('supplier.register');

        try {
            $supplier->generateAndSendOtp();
            $request->session()->put('supplier.verify_id', $supplier->id);
            noty()->success(__('تم إنشاء الحساب بنجاح وتم إرسال رمز التفعيل'));
        } catch (\Exception $e) {
            noty()->error($e->getMessage());
            $request->session()->put('supplier.verify_id', $supplier->id);
        }

        return redirect()->route('supplier.auth.verification');
    }

    public function verificationCode()
    {
        return view('supplier::website.auth.verefication-code-2');
    }

    public function submitVerificationCode(Request $request): RedirectResponse
    {
        $codes = $request->input('codes', []);
        $code = is_array($codes) ? implode('', $codes) : (string) $request->input('code');

        if (! $code || ! preg_match('/^[0-9]{5}$/', $code)) {
            return back()->withErrors(['codes' => __('كود التفعيل غير صالح')]);
        }

        // Registration verification flow
        $verifyId = $request->session()->get('supplier.verify_id');
        if ($verifyId) {
            $supplier = Supplier::find($verifyId);
            if (! $supplier) {
                return redirect()->route('supplier.auth.register.step2');
            }

            try {
                $supplier->verifyAndDeleteOtp($code);
                $request->session()->forget('supplier.verify_id');
                noty()->success(__('تم تفعيل الحساب بنجاح'));

                return redirect()->route('supplier.auth.register.success');
            } catch (\Exception $e) {
                return back()->withErrors(['codes' => $e->getMessage()]);
            }
        }

        // Password reset verification flow via OTP
        $resetVerifyId = $request->session()->get('supplier.reset_verify_id');
        if ($resetVerifyId) {
            $supplier = Supplier::find($resetVerifyId);
            if (! $supplier) {
                return redirect()->route('supplier.auth.forget');
            }

            try {
                $supplier->verifyAndDeleteOtp($code);
            } catch (\Exception $e) {
                $message = $e->getMessage();
                if ($e instanceof \Illuminate\Http\Exceptions\HttpResponseException) {
                    $data = $e->getResponse()->getData(true);
                    $message = $data['message'] ?? $message;
                }

                noty()->error($message);

                return back()->withInput();
            }

            $request->session()->forget('supplier.reset_verify_id');
            $request->session()->put('supplier.reset_verified', true);

            return redirect()->route('supplier.auth.new_password');
        }

        return back()->withErrors(['codes' => __('كود التفعيل غير صحيح')]);
    }

    public function registerSuccess()
    {
        return view('supplier::website.auth.register-success');
    }

    public function logout(Request $request): RedirectResponse
    {
        auth()->guard('supplier')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('supplier.auth.login');
    }

    public function deleteAccount(Request $request): RedirectResponse
    {
        $supplier = auth()->guard('supplier')->user();
        $prefix = 'deleted_'.time().'_';

        $supplier->update([
            'email' => $prefix.$supplier->email,
            'phone' => $prefix.$supplier->phone,
            'commercial_registration_number' => $prefix.$supplier->commercial_registration_number,
            'tax_number' => $prefix.$supplier->tax_number,
            'municipality_license_number' => $prefix.$supplier->municipality_license_number,
        ]);

        $supplier->tokens()->delete();
        $supplier->delete();
        auth()->guard('supplier')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        noty()->success(__('Account deleted successfully'));

        return redirect()->route('supplier.auth.login');
    }
}
