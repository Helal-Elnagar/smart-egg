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
            'data' => [
                'title_en' => $this->titleEn,
                'title_ar' => $this->titleAr,
                'message_en' => $this->messageEn,
                'message_ar' => $this->messageAr,
                'type' => $this->type ?? 'general',
            ],
        ];

        if ($this->tokens !== []) {
            $payload['tokens'] = $this->tokens;
        } elseif (! is_null($this->to)) {
            $payload['topic'] = $this->to;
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
