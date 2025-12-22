<?php

namespace Modules\Auction\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Auction\Models\Auction;

class NewAuctionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Auction $auction) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title_ar' => 'مزاد جديد متاح',
            'title_en' => 'New Auction Available',
            'message_ar' => "تم نشر مزاد جديد رقم #{$this->auction->id}",
            'message_en' => "A new auction has been posted #{$this->auction->id}",
            'auction_id' => $this->auction->id,
            'type' => 'new_auction',
        ];
    }
}

