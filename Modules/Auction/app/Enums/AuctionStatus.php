<?php

namespace Modules\Auction\Enums;

enum AuctionStatus: string
{
    case WAITING_FOR_OFFERS = 'waiting_for_offers';
    case PROPSAL_SENT = 'propsal_sent';
    case CANCELLED = 'cancelled';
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
        // dd(app()->getLocale());
        if (app()->getLocale() === 'ar') {
            return match ($this) {
                self::WAITING_FOR_OFFERS => 'في انتظار عروض الأسعار',
                self::PROPSAL_SENT => 'تم إرسال عرض سعر',
                self::CANCELLED => 'ملغي',
                self::WAITING_FOR_OFFER_ACCEPTANCE => 'في انتظار قبول عرض سعر',
                self::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'في انتظار التأكيد والدفع',
                self::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE => 'في انتظار تأكيد الدفع من جهة التمويل',
                self::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'في انتظار الموافقة على سند الأمر',
                self::WAITING_FOR_SUPPLIER_ACCEPTANCE => 'في انتظار قبول المورد',
                self::PAID_AND_PROCESSING => 'تم الدفع وجاري التجهيز',
                self::PROCESSED => 'تم التجهيز',
                self::SHIPPING => 'جاري الشحن',
                self::SHIPPED_AND_WAITING_DELIVERY => 'تم الشحن وفي انتظار الاستلام',
                self::RECEIVED => 'تم الاستلام',
                self::CLOSED => 'مغلق',
                default => $this->value,
            };
        }

        return match ($this) {
            self::WAITING_FOR_OFFERS => 'Waiting for offers',
            self::PROPSAL_SENT => 'Proposal sent',
            self::CANCELLED => 'Cancelled',
            self::WAITING_FOR_OFFER_ACCEPTANCE => 'Waiting for offer acceptance',
            self::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'Waiting for confirmation and payment',
            self::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE => 'Waiting for payment confirmation from finance',
            self::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'Waiting for promissory note approval',
            self::WAITING_FOR_SUPPLIER_ACCEPTANCE => 'Waiting for supplier acceptance',
            self::PAID_AND_PROCESSING => 'Paid and processing',
            self::PROCESSED => 'Processed',
            self::SHIPPING => 'Shipping',
            self::SHIPPED_AND_WAITING_DELIVERY => 'Shipped and waiting delivery',
            self::RECEIVED => 'Received',
            self::CLOSED => 'Closed',
            default => $this->value,
        };
    }
}
