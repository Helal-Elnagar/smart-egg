<?php

namespace Modules\Auction\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;

class AuctionStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Auction $auction, public AuctionStatus $status) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    protected function labelEn(AuctionStatus $status): string
    {
        return match ($status) {
            AuctionStatus::WAITING_FOR_OFFERS => 'Waiting for offers',
            AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE => 'Waiting for offer acceptance',
            AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'Waiting for confirmation and payment',
            AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE => 'Waiting for payment confirmation from finance',
            AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'Waiting for promissory note approval',
            AuctionStatus::WAITING_FOR_SUPPLIER_ACCEPTANCE => 'Waiting for supplier acceptance',
            AuctionStatus::PAID_AND_PROCESSING => 'Paid and processing',
            AuctionStatus::PROCESSED => 'Processed',
            AuctionStatus::SHIPPING => 'Shipping',
            AuctionStatus::SHIPPED_AND_WAITING_DELIVERY => 'Shipped and waiting delivery',
            AuctionStatus::RECEIVED => 'Received',
            AuctionStatus::CLOSED => 'Closed',
        };
    }

    public function toArray($notifiable): array
    {
        return [
            'title_ar' => 'تم تحديث حالة المزاد',
            'title_en' => 'Auction Status Updated',
            'message_ar' => "تم تغيير حالة المزاد رقم #{$this->auction->id} إلى: " . $this->status->label(),
            'message_en' => "Auction #{$this->auction->id} status changed to: " . $this->labelEn($this->status),
            'auction_id' => $this->auction->id,
            'status' => $this->status->value,
            'type' => 'auction_status_changed',
        ];
    }
}

