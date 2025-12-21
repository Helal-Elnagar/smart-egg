    <?php

namespace Modules\Auction\Enums;

enum AuctionStatus: string
{
    case WAITING_FOR_OFFERS = 'waiting_for_offers';
    case WAITING_FOR_OFFER_ACCEPTANCE = 'waiting_for_offer_acceptance';
    case WAITING_FOR_CONFIRMATION_AND_PAYMENT = 'waiting_for_confirmation_and_payment';
    case WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE = 'waiting_for_payment_confirmation_from_finance';
    case WAITING_FOR_PROMISSORY_NOTE_APPROVAL = 'waiting_for_promissory_note_approval';
    case WAITING_FOR_SUPPLIER_ACCEPTANCE = 'waiting_for_supplier_acceptance';
    case PAID_AND_PROCESSING = 'paid_and_processing';
    case PROCESSED = 'processed';
    case SHIPPING = 'shipping';
    case SHIPPED_AND_WAITING_DELIVERY = 'shipped_and_waiting_delivery';
    case RECEIVED = 'received';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match($this) {
            self::WAITING_FOR_OFFERS => 'في انتظار عروض الأسعار',
            self::WAITING_FOR_OFFER_ACCEPTANCE => 'في انتظار قبول عرض سعر',
            self::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'في انتظار التأكيد والدفع',
            self::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE => 'في انتظار تأكيد الدفع من جهة التمويل',
            self::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'في انتظار الموافقة على سند الأمر',
            self::WAITING_FOR_SUPPLIER_ACCEPTANCE => 'في انتظار قبول المورد',
            self::PAID_AND_PROCESSING => 'تم الدفع وجاري التجهيز', // Corrected in match
            self::PROCESSED => 'تم التجهيز',
            self::SHIPPING => 'جاري الشحن',
            self::SHIPPED_AND_WAITING_DELIVERY => 'تم الشحن وفي انتظار الاستلام',
            self::RECEIVED => 'تم الاستلام',
            self::CLOSED => 'مغلق',
            default => $this->value,
        };
    }
}
