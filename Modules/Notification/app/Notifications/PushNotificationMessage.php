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
        public array $additionalData = [],
        public ?int $auctionId = null
    ) {
        $this->onQueue('notifications');
    }

    public function via(object $notifiable): array
    {
        return [FirebaseChannel::class, 'database'];
    }

    public function toFirebase(object $notifiable): array
    {
        $baseData = [
            'title' => $this->titleEn,
            'body' => $this->messageEn,
            'data' => array_merge([
                'title_en' => $this->titleEn,
                'title_ar' => $this->titleAr,
                'message_en' => $this->messageEn,
                'message_ar' => $this->messageAr,
                'type' => $this->type ?? 'general',
                'auction_id' => $this->auctionId ?? ($this->additionalData['auction_id'] ?? null),
                'order_id' => $this->additionalData['order_id'] ?? ($this->auctionId ?? ($this->additionalData['auction_id'] ?? null)),
                'order_type' => $this->additionalData['order_type'] ?? 'auction',
            ], $this->additionalData),
        ];

        if ($this->tokens !== []) {
            $baseData['tokens'] = $this->tokens;
        } elseif (! is_null($this->to)) {
            $baseData['topic'] = $this->to;
        }

        return $baseData;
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
            'data' => array_merge([
                'auction_id' => $this->auctionId ?? ($this->additionalData['auction_id'] ?? null),
                'order_id' => $this->additionalData['order_id'] ?? ($this->auctionId ?? ($this->additionalData['auction_id'] ?? null)),
                'order_type' => $this->additionalData['order_type'] ?? 'auction',
            ], $this->additionalData),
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
            'auction_id' => $this->auctionId ?? ($this->additionalData['auction_id'] ?? null),
            'order_id' => $this->additionalData['order_id'] ?? ($this->auctionId ?? ($this->additionalData['auction_id'] ?? null)),
            'order_type' => $this->additionalData['order_type'] ?? 'auction',
        ];
    }
}
