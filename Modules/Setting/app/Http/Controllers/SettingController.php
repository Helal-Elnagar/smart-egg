<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Modules\Content\Models\Banner;
use Illuminate\Http\Request; 
use Modules\Dashboard\Models\Reason;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Dashboard\Enums\ReasonType;
use Modules\Setting\App\Http\Resource\ReasonResource;
use Modules\Setting\App\Http\Resource\PaymentMethodResource;

use Modules\Setting\App\Http\Resource\BannerResource;
use Modules\Setting\App\Http\Resource\NotificationsCollection;
use Modules\Setting\Models\Setting;

class SettingController extends Controller
{
    public function show(string $key)
    {
        $seeting = Setting::where('key', $key)->first();

        if (! $seeting) {
            return Responder::error('Setting not found');
        }

        return Responder::success(['key' => $seeting->key, 'value' => $seeting->value]);
    }

    public function fees()
    {
        $data = [
            'fees_fixed_shipping_fee' => (float) setting('fees_fixed_shipping_fee', 0),
            'fees_purchase_fee' => (float) setting('fees_purchase_fee', 0),
            'fees_financial_operations_fee' => (float) setting('fees_financial_operations_fee', 0),
            'fees_supplier_commission_percent' => (float) setting('fees_supplier_commission_percent', 0),
            'fees_minimum_order' => (float) setting('fees_minimum_order', 0),
            'auction_offer_timeout_hours' => (int) setting('auction_offer_timeout_hours', 24),
            'auction_acceptance_timeout_hours' => (int) setting('auction_acceptance_timeout_hours', 48),
        ];

        return Responder::success($data, __('apis.success'));
    }

    public function getNotifications()
    {
        $notifications = new NotificationsCollection(auth()->user()->notifications()->get());

        return Responder::paginated($notifications);
    }

    public function markNotificationAsRead($notification_id)
    {
        $notification = auth()->user()->notifications()->find($notification_id);

        if (! $notification) {
            return Responder::error(__('Item Not Found'));
        }

        $notification->markAsRead();

        return Responder::success([], __('apis.success'));
    }

    public function deleteNotifications()
    {
        auth()->user()->notifications()->delete();

        return Responder::success([], ['message' => __('apis.deleted')]);
    }

    public function deleteNotificationById($notification_id)
    {
        $notification = auth()->user()->notifications()->find($notification_id);

        if (! $notification) {
            return Responder::error([], ['message' => __('Item Not Found')], 404);
        }

        $notification->delete();

        return Responder::success([], ['message' => __('apis.deleted')]);
    }

    public function MarkAsReadNotifications()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function banners()
    {
        $locale = app()->getLocale();
        $imageKey = $locale === 'ar' ? 'image_ar' : 'image_en';

        $banners = Banner::where('is_active', 1)
            ->latest()
            ->get();

        return Responder::success(BannerResource::collection($banners));
    }

    public function deleteAccount()
    {
        $user = auth()->user();

        if (! $user) {
            return Responder::error(__('User not found'));
        }

        $timestamp = now()->timestamp;

        // Rename unique fields to allow reuse
        if (isset($user->email)) {
            $user->email = "deleted_{$timestamp}_".$user->email;
        }

        // Organization and Store use mobile_number
        if (isset($user->mobile_number)) {
            $user->mobile_number = "deleted_{$timestamp}_".$user->mobile_number;
        }

        // Supplier uses phone
        if (isset($user->phone)) {
            $user->phone = "deleted_{$timestamp}_".$user->phone;
        }

        $user->save();
        $user->delete();

        return Responder::success([], __('Account deleted successfully'));
    }
 public function reasons(Request $request)
    {
        $type = $request->query('type');

        if ($type && !ReasonType::isValid($type)) {
            return Responder::error(__('Invalid reason type'));
        }

        $reasons = Reason::query()
            ->when($type, fn($q) => $q->where('type', $type))
            ->latest()
            ->get();

        return Responder::success(
            ReasonResource::collection($reasons)
        );
    }

      public function paymentMethods()
    {
        $paymentMethods = PaymentMethodResource::collection(PaymentMethod::where('is_active' , 1)->get());
        return Responder::success($paymentMethods);
    }














}
