<?php

namespace Modules\Notification\Notifications;

use App\Notifications\Channels\FirebaseChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PushNotificationMessage extends Notification
{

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
   }

    public function via(object $notifiable): array
    {
        $channels = [];

        if ($notifiable instanceof \Illuminate\Database\Eloquent\Model) {
            $channels[] = 'database';
        }

        if ($this->shouldSendToFirebase($notifiable)) {
            $channels[] = FirebaseChannel::class;
        }

        return $channels;
    }

    protected function shouldSendToFirebase(object $notifiable): bool
    {
        if (! empty($this->tokens)) {
            return true;
        }

        if (! is_null($this->to)) {
            return true;
        }

        if (method_exists($notifiable, 'deviceTokens')) {
            if ($notifiable instanceof \Illuminate\Database\Eloquent\Model && $notifiable->relationLoaded('deviceTokens')) {
                return $notifiable->deviceTokens->isNotEmpty();
            }

            return $notifiable->deviceTokens()->exists();
        }

        if (class_exists(\App\Models\DeviceToken::class)) {
            return \App\Models\DeviceToken::where('tokenable_type', get_class($notifiable))
                ->where('tokenable_id', $notifiable->id)
                ->exists();
        }

        return false;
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

            if (! empty($tokens)) {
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
