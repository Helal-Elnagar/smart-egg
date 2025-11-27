<?php

namespace Modules\Setting\App\Http\Controllers;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use Modules\Content\Models\Banner;
use Modules\Setting\App\Http\Requests\Resource\BannerResource;
use Modules\Setting\App\Http\Requests\Resource\NotificationsCollection;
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

    public function getNotifications()
    {
        $notifications = new NotificationsCollection(auth()->user()->notifications()->get());

        return Responder::paginated($notifications);
    }

    public function markNotificationAsRead($notification_id)
    {
        $notification = auth()->user()->notifications()->find($notification_id);

        if (! $notification) {
            return Responder::error(__('apis.not_found'));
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
            return Responder::error([], ['message' => __('apis.not_found')], 404);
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
}
