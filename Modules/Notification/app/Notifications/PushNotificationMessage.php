<?php

namespace Modules\Notification\Notifications;

use App\Notifications\Channels\FirebaseChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PushNotificationMessage extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $titleAr,
        public string $titleEn,
        public string $messageAr,
        public string $messageEn,
        public ?string $to = null,
        public array $tokens = [],
        public ?string $type = null,
        public array $additionalData = []
    ) {
        $this->onQueue('notifications');
    }

    public function via(object $notifiable): array
    {
        return [FirebaseChannel::class, 'database'];
    }

    public function toFirebase(object $notifiable): array
    {
        $payload = [
            'title' => $this->titleEn,
            'body' => $this->messageEn,
            'data' => array_merge([
                'title_en' => $this->titleEn,
                'title_ar' => $this->titleAr,
                'message_en' => $this->messageEn,
                'message_ar' => $this->messageAr,
                'type' => $this->type ?? 'general',
            ], $this->additionalData),
        ];

        if ($this->tokens !== []) {
            $payload['tokens'] = $this->tokens;
        } elseif (! is_null($this->to)) {
            $payload['topic'] = $this->to;
        } else {
            // Auto-discover tokens from notifiable
            $tokens = [];
            
            if (method_exists($notifiable, 'deviceTokens')) {
                $tokens = $notifiable->deviceTokens()->pluck('token')->toArray();
            } elseif (class_exists(\App\Models\DeviceToken::class)) {
                $tokens = \App\Models\DeviceToken::where('tokenable_type', get_class($notifiable))
                    ->where('tokenable_id', $notifiable->id)
                    ->pluck('token')
                    ->toArray();
            }

            if (!empty($tokens)) {
                $payload['tokens'] = $tokens;
            }
        }

        return $payload;
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title_en' => $this->titleEn,
            'title_ar' => $this->titleAr,
            'message_en' => $this->messageEn,
            'message_ar' => $this->messageAr,
            'type' => $this->type ?? 'general',
            'sent_at' => now()->toDateTimeString(),
            'data' => $this->additionalData,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title_en' => $this->titleEn,
            'title_ar' => $this->titleAr,
            'message_en' => $this->messageEn,
            'message_ar' => $this->messageAr,
            'type' => $this->type ?? 'general',
        ];
    }
}
