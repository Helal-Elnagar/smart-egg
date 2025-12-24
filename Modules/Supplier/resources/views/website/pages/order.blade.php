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
            @if($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS)
              @if(! $myOffer)
              <button type="button" class="send-proposal-btn" data-toggle="modal" data-target="#sendProposalModal" @if(isset($offerWindowExpired) && $offerWindowExpired) disabled @endif>
                  {{ 'إرسال عرض سعر' }}
              </button>
              @endif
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
                 $status = $auction->status;
                 $isMyOfferSent = $myOffer ? true : false;
              @endphp
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && !$isMyOfferSent ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار عروض الأسعار @if($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && !$isMyOfferSent && isset($offerRemaining)) <span class="price-note"> باقي {{ $offerRemaining }} على انتهاء الجولة </span> @endif
              </li>
              <li class="{{ ($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && $isMyOfferSent) || $status === \Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT || $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم إرسال عرض سعر
                @if($status === \Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT)
                  @isset($offerCreatedText)
                    <span> {{ $offerCreatedText }} </span>
                  @endisset
                @endif
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار قبول عرض السعر
                @if($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && isset($acceptanceRemaining))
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
            $curStatus = $auction->status;
            $nextStatus = match($curStatus) {
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => S::PAID_AND_PROCESSING,
              S::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => S::PAID_AND_PROCESSING,
              S::PAID_AND_PROCESSING => S::PROCESSED,
              S::PROCESSED => S::SHIPPING,
              S::SHIPPING => S::SHIPPED_AND_WAITING_DELIVERY,
              S::SHIPPED_AND_WAITING_DELIVERY => S::RECEIVED,
              default => null,
            };
            $nextText = match($curStatus) {
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'تم الدفع وجاري التجهيز',
              S::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => 'الموافقة على سند الأمر',
              S::PAID_AND_PROCESSING => 'تم التجهيز',
              S::PROCESSED => 'جاري الشحن',
              S::SHIPPING => 'تم الشحن وفي انتظار الاستلام',
              S::SHIPPED_AND_WAITING_DELIVERY => 'تم الاستلام',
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
        </div>
        
      </div>
    </div>
    @include('supplier::website.partials.footer')
@endsection
