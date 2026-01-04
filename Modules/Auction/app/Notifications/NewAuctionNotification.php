<?php

namespace Modules\Auction\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Auction\Models\Auction;
use App\Notifications\Channels\FirebaseChannel;

class NewAuctionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Auction $auction) {}

    public function via($notifiable)
    {
        return ['database', FirebaseChannel::class];
    }

    public function toArray($notifiable): array
    {
        return [
            'title_ar' => 'مزاد جديد متاح',
            'title_en' => 'New Auction Available',
            'message_ar' => "تم نشر مزاد جديد رقم #{$this->auction->id}",
            'message_en' => "A new auction has been posted #{$this->auction->id}",
            'auction_id' => $this->auction->id,
            'order_id' => $this->auction->id,
            'order_type' => 'auction',
            'type' => 'new_auction',
        ];
    }

    public function toFirebase($notifiable): array
    {
        $tokens = [];
        if (method_exists($notifiable, 'deviceTokens')) {
            $tokens = $notifiable->deviceTokens()->pluck('token')->toArray();
        } elseif (class_exists(\App\Models\DeviceToken::class)) {
            $tokens = \App\Models\DeviceToken::where('tokenable_type', get_class($notifiable))
                ->where('tokenable_id', $notifiable->id)
                ->pluck('token')
                ->toArray();
        }

        $payload = [
            'title' => 'New Auction Available',
            'body' => "A new auction has been posted #{$this->auction->id}",
            'data' => [
                'title_en' => 'New Auction Available',
                'title_ar' => 'مزاد جديد متاح',
                'message_en' => "A new auction has been posted #{$this->auction->id}",
                'message_ar' => "تم نشر مزاد جديد رقم #{$this->auction->id}",
                'type' => 'new_auction',
                'auction_id' => (string) $this->auction->id,
                'order_id' => (string) $this->auction->id,
                'order_type' => 'auction',
            ],
        ];

        if (! empty($tokens)) {
            $payload['tokens'] = $tokens;
        }

        return $payload;
    }
}
