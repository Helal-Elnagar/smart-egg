<?php

namespace Modules\Order\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Order\Models\Order;
use App\Notifications\Channels\FirebaseChannel;

class OrderCancellationResolutionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $action // 'accept' or 'reject'
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if ($this->shouldSendToFirebase($notifiable)) {
            $channels[] = FirebaseChannel::class;
        }

        return $channels;
    }

    public function toDatabase(object $notifiable): array
    {
        $isApproved = $this->action === 'accept';
        $titleKey = $isApproved ? 'notifications.order_cancellation_approved_title' : 'notifications.order_cancellation_rejected_title';
        $messageKey = $isApproved ? 'notifications.order_cancellation_approved_message' : 'notifications.order_cancellation_rejected_message';
        $type = $isApproved ? 'order_cancellation_approved' : 'order_cancellation_rejected';

        return [
            'title_en' => __($titleKey, [], 'en'),
            'title_ar' => __($titleKey, [], 'ar'),
            'message_en' => __($messageKey, ['order_id' => $this->order->order_number ?? $this->order->id], 'en'),
            'message_ar' => __($messageKey, ['order_id' => $this->order->order_number ?? $this->order->id], 'ar'),
            'type' => $type,
            'order_id' => $this->order->id,
            'order_type' => 'normal', // Or 'refund' if applicable, but resolution usually implies normal flow or cancellation
        ];
    }

    public function toFirebase(object $notifiable): array
    {
        $data = $this->toDatabase($notifiable);

        $locale = $notifiable->locale ?? app()->getLocale(); 
        $title = $locale === 'ar' ? $data['title_ar'] : $data['title_en'];
        $body = $locale === 'ar' ? $data['message_ar'] : $data['message_en'];

        $payload = [
            'title' => $title,
            'body' => $body,
            'data' => [
                'type' => $data['type'],
                'order_id' => (string) $this->order->id,
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
            ],
        ];

        // Fetch tokens
        if (method_exists($notifiable, 'deviceTokens')) {
             $tokens = $notifiable->deviceTokens()->pluck('token')->toArray();
             if (!empty($tokens)) {
                 $payload['tokens'] = $tokens;
             }
        } elseif (class_exists(\App\Models\DeviceToken::class)) {
            // Fallback generic token lookup
             $tokens = \App\Models\DeviceToken::where('tokenable_type', get_class($notifiable))
                ->where('tokenable_id', $notifiable->id)
                ->pluck('token')
                ->toArray();
             if (!empty($tokens)) {
                 $payload['tokens'] = $tokens;
             }
        }

        return $payload;
    }

    protected function shouldSendToFirebase(object $notifiable): bool
    {
        if (method_exists($notifiable, 'deviceTokens')) {
            if ($notifiable instanceof \Illuminate\Database\Eloquent\Model && $notifiable->relationLoaded('deviceTokens')) {
                return $notifiable->deviceTokens->isNotEmpty();
            }
            return $notifiable->deviceTokens()->exists();
        }
        return false;
    }
}
