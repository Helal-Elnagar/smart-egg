<?php

namespace Modules\Auction\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Auction\App\Models\AuctionOffer;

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
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'تم قبول عرض السعر',
            'body' => "تم قبول عرض السعر الخاص بك للمزاد رقم #{$this->offer->auction_id}",
            'auction_id' => $this->offer->auction_id,
            'offer_id' => $this->offer->id,
            'type' => 'offer_accepted'
        ];
    }
}
