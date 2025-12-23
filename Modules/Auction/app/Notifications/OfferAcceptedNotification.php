<?php

namespace Modules\Auction\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Auction\Models\AuctionOffer;
use App\Notifications\Channels\FirebaseChannel;

class OfferAcceptedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $offer;

    public function __construct(AuctionOffer $offer)
    {
        $this->offer = $offer;
    }

    public function via($notifiable)
    {
        return ['database', FirebaseChannel::class];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'تم قبول عرض السعر',
            'body' => "تم قبول عرض السعر الخاص بك للمزاد رقم #{$this->offer->auction_id}",
            'auction_id' => $this->offer->auction_id,
            'offer_id' => $this->offer->id,
            'type' => 'offer_accepted',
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
            'title' => 'Offer Accepted',
            'body' => "Your offer was accepted for auction #{$this->offer->auction_id}",
            'data' => [
                'title_en' => 'Offer Accepted',
                'title_ar' => 'تم قبول عرض السعر',
                'message_en' => "Your offer was accepted for auction #{$this->offer->auction_id}",
                'message_ar' => "تم قبول عرض السعر الخاص بك للمزاد رقم #{$this->offer->auction_id}",
                'type' => 'offer_accepted',
                'auction_id' => (string) $this->offer->auction_id,
                'offer_id' => (string) $this->offer->id,
            ],
        ];

        if (! empty($tokens)) {
            $payload['tokens'] = $tokens;
        }

        return $payload;
    }
}
