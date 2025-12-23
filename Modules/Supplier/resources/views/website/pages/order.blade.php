@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تفاصيل المزاد')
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
              <i class="las la-arrow-right dashboard-title-icon"></i> تفاصيل المزاد #{{ $auction->id }}
            </h2>
            <!-- send-proposal modal -->
            @if($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && ! $myOffer)
            <button type="button" class="send-proposal-btn" data-toggle="modal" data-target="#sendProposalModal"> 
                {{ 'إرسال عرض سعر' }}
            </button>
            @endif

            <!-- Modal -->
            <div class="modal fade" id="sendProposalModal" tabindex="-1" aria-labelledby="sendProposalModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="border-radius: 10px; background: transparent linear-gradient(180deg, #FFFFFF 0%, #FFFFFF 100%) 0% 0% no-repeat padding-box; opacity: 1;">
                  <form action="{{ route('supplier.website.auctions.offer', $auction->id) }}" method="POST">
                  @csrf
                  <div class="modal-header border-0">
                    <h5 class="modal-title font-weight-bold" id="sendProposalModalLabel">{{ 'ارسال عرض سعر' }} </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    @foreach($auction->items as $item)
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                       <!-- Left Side: Inputs -->
                       <div class="d-flex align-items-center" style="gap: 15px; width: 60%;">
                           <div style="flex: 1;">
                               <label class="form-label small text-muted">السعر</label>
                               <div class="input-group">
                                   <input type="number" step="0.01" name="prices[{{ $item->id }}]" class="form-control" style="background: #F1F1F1; border-radius: 50px; border: none; height: 44px;" placeholder="ر.س" required>
                               </div>
                           </div>
                       </div>
                       
                       <!-- Right Side: Product Info -->
                       <div class="d-flex align-items-center text-right" style="gap: 15px; width: 40%; justify-content: flex-end;">
                           <div>
                               <h6 class="mb-1 font-weight-bold" style="font-size: 14px;">{{ $item->product->name ?? '' }} - {{ $item->variant->name ?? '' }}</h6>
                               <div class="d-flex align-items-center justify-content-end text-muted small mb-1">
                                   <span class="ml-2"><i class="las la-box"></i> {{ $item->variant->name ?? '' }}</span>
                                   <span><i class="las la-th-large"></i> {{ $item->product->product_type ?? '' }}</span>
                               </div>
                               <div class="font-weight-bold" style="font-size: 14px;">
                                   الكمية المطلوبة <span class="text-dark">{{ $item->quantity }}</span>
                               </div>
                           </div>
                           <img src="{{ $item->product->image_url ?? asset('storage/images/default.png') }}" alt="Product" class="rounded" style="width: 84px; height: 84px; object-fit: cover;">
                       </div>
                    </div>
                    @endforeach
                  </div>
                  <div class="modal-footer border-0 justify-content-center">
                    <button type="submit" class="btn btn-warning text-white font-weight-bold px-5" style="border-radius: 50px; height: 44px; width: 226px; background-color: #FFC107; border: none;"> ارسال </button>
                  </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <ul class="order-list order-list-block">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم المزاد </label> #{{ $auction->id }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ الإنشاء </label> {{ $auction->created_at->format('Y/m/d') }}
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
              <i class="las la-tag order-list-icon"></i> حالة المزاد </label>
            <ul class="linked-list">
              @php
                 $status = $auction->status;
                 $isMyOfferSent = $myOffer ? true : false;
              @endphp
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && !$isMyOfferSent ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار عروض الأسعار
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && $isMyOfferSent ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> تم إرسال عرض سعر
              </li>
              <li class="{{ $status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> في انتظار قبول عرض السعر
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
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-comment order-list-icon"></i> الملاحظات والشروط </label>
            <p class="order-text"> {{ $auction->notes ?? 'لا توجد ملاحظات' }} </p>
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
