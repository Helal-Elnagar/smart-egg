@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تفاصيل الطلب')
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
    <!--  dashboard -->
    <div class="container">
      <div class="dashboard-section">
        @include('supplier::website.partials.sidebar')
        <div class="dashboard-content">
          <div class="dashboard-title-bar">
            <h2 class="dashboard-title">
              <i class="las la-arrow-right dashboard-title-icon"></i> تفاصيل الطلب #{{ $auction->id }}
            </h2>
            <!-- send-proposal modal -->
            @php
              $canSendOffer = ($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && ! $myOffer && (!isset($offerWindowExpired) || !$offerWindowExpired))
                || ($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && ! $myOffer && ! $auction->supplier_id);
            @endphp
            @if($canSendOffer)
              <button type="button" class="send-proposal-btn" data-toggle="modal" data-target="#sendProposalModal">
                  {{ 'إرسال عرض سعر' }}
              </button>
            @endif

            @include('supplier::website.pages.partials.price_offer_modal')
          </div>
          <ul class="order-list order-list-block">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الجولة </label> #{{ $auction->id }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ ووقت إنشاء الجولة </label> {{ $auction->created_at->format('Y/m/d') }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label>
              @if($auction->bank)
                بنك - {{ $auction->bank->name }}
              @else
                {{ $auction->paymentMethod->name ?? 'غير محدد' }}
              @endif
            </li>
            @if($auction->company)
            <li>
              <label class="order-label">
                <i class="las la-building order-list-icon"></i> الشركة </label> {{ $auction->company->name }}
            </li>
            @endif
          </ul>
          <div class="order-status-block">
              <label class="order-label">
              <i class="las la-tag order-list-icon"></i> حالة الطلب </label>
            <ul class="linked-list">
              @php
                $status = isset($supplierCopy) && $supplierCopy ? $supplierCopy->status : $auction->status;
                $isMyOfferSent = $myOffer ? true : false;
              @endphp
              <li class="{{ (($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS) || ($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)) && !$isMyOfferSent ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار عروض الأسعار
                @if((in_array($status, [\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS, \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE], true)) && !$isMyOfferSent && isset($offerRemaining) && !($offerWindowExpired ?? false))
                  <span class="price-note"> باقي {{ $offerRemaining }} على انتهاء الجولة </span>
                @endif
              </li>
              <li class="{{ ($isMyOfferSent && in_array($status, [\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS, \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE], true)) || $status === \Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم إرسال عرض سعر
                @if($status === \Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT)
                  @isset($offerCreatedText)
                    <span> {{ $offerCreatedText }} </span>
                  @endisset
                @endif
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $isMyOfferSent ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار قبول عرض السعر
                @if($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $isMyOfferSent && isset($acceptanceRemaining))
                    <span class="price-note"> باقي {{ $acceptanceRemaining }} على الإلغاء </span>
                @endif
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار التأكيد والدفع
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار تأكيد الدفع من جهة التمويل
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار الموافقة على سند الأمر
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم الدفع وجاري التجهيز
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::PROCESSED ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم التجهيز
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::SHIPPING ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> جاري الشحن
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::SHIPPED_AND_WAITING_DELIVERY ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم الشحن وفي انتظار الاستلام
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::RECEIVED ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم الاستلام
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::CLOSED ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> مغلق
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::CANCELLED ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> ملغي
              </li>
            </ul>
          </div>
          @php
            use Modules\Auction\Enums\AuctionStatus as S;
            $curStatus = isset($supplierCopy) && $supplierCopy ? $supplierCopy->status : $auction->status;
            $nextStatus = match($curStatus) {
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => S::PAID_AND_PROCESSING,
              S::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => S::PAID_AND_PROCESSING,
              S::PAID_AND_PROCESSING => S::PROCESSED,
              S::PROCESSED => S::SHIPPING,
              S::SHIPPING => S::SHIPPED_AND_WAITING_DELIVERY,
              default => null,
            };
            if (isset($supplierCopy) && $supplierCopy && in_array($supplierCopy->status, [S::CLOSED, S::CANCELLED], true)) {
              $nextStatus = null;
            }
            $nextText = match($curStatus) {
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'تم الدفع وجاري التجهيز',
              S::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'الموافقة على سند الأمر',
              S::PAID_AND_PROCESSING => 'تم التجهيز',
              S::PROCESSED => 'جاري الشحن',
              S::SHIPPING => 'تم الشحن وفي انتظار الاستلام',
              default => null,
            };
          @endphp
          @if($nextStatus)
          <div class="submit-btn-div" style="margin-top: 16px;">
            <form action="{{ route('supplier.website.auctions.status', $auction->id) }}" method="POST">
              @csrf
              <input type="hidden" name="status" value="{{ $nextStatus->value }}">
              <button type="submit" class="submit-btn"> {{ $nextText }} </button>
            </form>
          </div>
          @endif
          @if($auction->closed_at)
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-calendar-check order-list-icon"></i> تاريخ الإغلاق </label>
            <p class="order-text"> {{ $auction->closed_at->format('Y/m/d H:i') }} </p>
          </div>
          @endif
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-truck order-list-icon"></i> عنوان التوصيل </label>
            @if($auction->address)
            <p class="order-text"> {{ $auction->address->name ?? '' }} </p>
            <p class="order-text"> {{ $auction->address->address ?? '' }} </p>
            <p class="order-text"> {{ $auction->address->phone ?? '' }} </p>
            @else
            <p class="order-text"> غير محدد </p>
          @endif
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-comment order-list-icon"></i> الملاحظات والشروط </label>
            <p class="order-text"> {{ $auction->notes ?? 'لا توجد ملاحظات' }} </p>
          </div>
          @if($auction->status === \Modules\Auction\Enums\AuctionStatus::CANCELLED && ($auction->reason || $auction->reason_notes))
          @php
            $reasonText = trim(($auction->reason ? $auction->reason->getTranslation('name', app()->getLocale()) : '') . ($auction->reason && $auction->reason_notes ? ' - ' : '') . ($auction->reason_notes ?? ''));
          @endphp
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-ban order-list-icon"></i> سبب الإلغاء </label>
            <p class="order-text"> {{ $reasonText ?: 'غير محدد' }} </p>
          </div>
          @endif

          @if($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $myOffer)
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-boxes order-list-icon"></i> عرض السعر المرسل </label>
            @foreach($myOffer->items as $offerItem)
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  <img class="img-responsive" src="{{ $offerItem->product->image_url ?? asset('images/01.png') }}" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> {{ $offerItem->product->name }} @if($offerItem->variant) - {{ $offerItem->variant->name }} @endif </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> {{ __($offerItem->product->product_type) }}
                    </li>
                    @if($offerItem->variant)
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> {{ $offerItem->variant->name }}
                    </li>
                    @endif
                  </ul>
                  <div class="product-det">
                    <ul class="product-details-list">
                      <li class="product-details-list-label"> الكمية المطلوبة </li>
                      <li> {{ $offerItem->quantity }} </li>
                    </ul>
                    <ul class="product-details-list">
                      <li class="product-details-list-label"> السعر المعروض </li>
                      <li> {{ number_format($offerItem->price, 2) }} ر.س </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif

          @if($auction->status !== \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-boxes order-list-icon"></i> المنتجات </label>
            @foreach($auction->items as $item)
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  <img class="img-responsive" src="{{ $item->product->image_url ?? asset('images/01.png') }}" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> {{ $item->product->name }} @if($item->variant) - {{ $item->variant->name }} @endif </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> {{ __($item->product->product_type) }}
                    </li>
                    @if($item->variant)
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> {{ $item->variant->name }}
                    </li>
                    @endif
                  </ul>
                  <ul class="product-details-list">
                    <li class="product-details-list-label"> الكمية المطلوبة </li>
                    <li> {{ $item->quantity }} </li>
                  </ul>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif
          <div class="order-status-block">
            @php
                $fees_shipping = $auction->fees_shipping ?? 0;
                $fees_purchase = $auction->fees_purchase ?? 0;
                $fees_financial_operations = $auction->fees_financial_operations ?? 0;
                $fees_minimum_adjustment = $auction->fees_minimum_adjustment ?? 0;
                $fees_vat = $auction->fees_vat ?? 0;
                $total_amount = $auction->total_amount ?? 0;
                $items_total = $total_amount - $fees_vat - $fees_shipping - $fees_purchase - $fees_financial_operations - $fees_minimum_adjustment;
            @endphp
          <ul class="total-list">
            <li>
              <span class="total-list-text"> اجمالي التكلفة </span>
              <span class="total-list-text"> {{ number_format($items_total, 2) }} ر.س </span>
            </li>
            <li>
              <span class="total-list-text"> إجمالي رسوم التوصيل </span>
              <span class="total-list-text"> {{ number_format($fees_shipping, 2) }} ر.س </span>
            </li>
            <li>
              <span class="total-list-text"> ضريبة القيمة المضافة </span>
              <span class="total-list-text"> {{ number_format($fees_vat, 2) }} ر.س </span>
            </li>
            <li>
              <span class="total-list-text"> إجمالي التكلفة بعد الضريبة </span>
              <span class="total-list-text"> {{ number_format($total_amount, 2) }} ر.س </span>
            </li>
            <li>
              <span class="total-list-text"> الإجمالي المستحق </span>
              <span class="total-list-text"> {{ number_format($total_amount, 2) }} ر.س </span>
            </li>
          </ul>
        </div>
        @if($auction->media->count() > 0)
        <div class="order-status-block">
          <label class="order-label">
            <i class="las la-file order-list-icon"></i> المرفقات </label>
          @foreach($auction->media as $media)
          <div class="attachment-bar">
            <div class="attachment-details">
              <span class="order-text"> {{ $media->file_name }} </span>
            </div>
            <a href="{{ $media->getUrl() }}" target="_blank" class="download-link"> تحميل </a>
          </div>
          @endforeach
        </div>
        @endif
      
        </div>
        
      </div>
    </div>
    @include('supplier::website.partials.footer')
@endsection
