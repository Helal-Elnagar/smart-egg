<?php

namespace Modules\Auction\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Auction\App\Models\AuctionOffer;

class NewOfferReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $offer;

    public function __construct(AuctionOffer $offer)
    {
        $this->offer = $offer;
    }

    public function via($notifiable)
    {
        return ['database']; // Add 'mail', 'fcm' etc. as needed
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'عرض سعر جديد',
            'body' => "تم استلام عرض سعر جديد للمزاد رقم #{$this->offer->auction_id} بقيمة {$this->offer->price}",
            'auction_id' => $this->offer->auction_id,
            'offer_id' => $this->offer->id,
            'type' => 'new_offer_received'
        ];
    }
}
