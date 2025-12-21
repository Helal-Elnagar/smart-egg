<?php

namespace Modules\Notification\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\Notification\App\Http\Requests\PushNotification\StoreRequest;
use Modules\Notification\Notifications\PushNotificationMessage;
use Modules\Stores\App\Models\Store;
use Modules\Organiztion\App\Models\Organization;
use Modules\Supplier\App\Models\Supplier;

class PushNotificationController extends Controller
{
    public function create(): View
    {
        return view('notification::push_notifications.create');
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $audience = $data['audience'];
        $users = collect();

        if ($audience === 'store') {
            $users = Store::with('deviceTokens')->get();
        } elseif ($audience === 'organization') {
            $users = Organization::with('deviceTokens')->get();
        } elseif ($audience === 'supplier') {
            $users = Supplier::with('deviceTokens')->get();
        }

        $users = $users->filter(fn ($user) => $user->deviceTokens->isNotEmpty());

        if ($users->isEmpty()) {
            noty()->warning(__('No users with FCM tokens found for selected audience'));

            return redirect()->route('dashboard.push.create');
        }

        $sentCount = 0;
        foreach ($users as $user) {
            $userTokens = $user->deviceTokens->pluck('token')->filter()->unique()->values()->all();

            if (! empty($userTokens)) {
                $user->notify(new PushNotificationMessage(
                    titleAr: $data['title_ar'],
                    titleEn: $data['title_en'],
                    messageAr: $data['message_ar'],
                    messageEn: $data['message_en'],
                    to: null,
                    tokens: $userTokens,
                    type: 'push_notification',
                    additionalData: [
                        'audience' => $audience,
                        'sent_from' => 'dashboard',
                    ]
                ));
                $sentCount++;
            }
        }

        noty()->success(__('Notification sent to :count users', ['count' => $sentCount]));

        return redirect()->route('dashboard.push.create');
    }
}
