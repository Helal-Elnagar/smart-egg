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
              <div class="modal-dialog">
                <div class="modal-content">
                  <form action="{{ route('supplier.website.auctions.offer', $auction->id) }}" method="POST">
                  @csrf
                  <div class="modal-header">
                    <h5 class="modal-title" id="sendProposalModalLabel">{{ $myOffer ? 'تحديث عرض السعر' : 'إرسال عرض سعر' }} </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <div class="proposal-block" style="display: flex; gap: 24px; align-items: flex-start;">
                      <div class="proposal-inputs" style="flex: 1;">
                        <div class="form-block" style="width: 100%;">
                          <label class="form-label"> السعر (ر.س) </label>
                          <div class="form-input-div">
                            <span class="arrow-icon"> ر.س </span>
                            <input type="number" step="0.01" name="price" class="form-input-1" placeholder="أدخل السعر" value="{{ $myOffer->price ?? '' }}">
                          </div>
                        </div>
                      </div>
                      <div class="proposal-notes" style="flex: 1;">
                        <div class="form-block">
                          <label class="form-label"> ملاحظات </label>
                          <div class="form-input-div">
                            <textarea name="notes" class="form-input-1" rows="3">{{ $myOffer->notes ?? '' }}</textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="submit-btn-div">
                    <button type="submit" class="submit-btn"> إرسال </button>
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
              S::PAID_AND_PROCESSING => S::PROCESSED,
              S::PROCESSED => S::SHIPPING,
              S::SHIPPING => S::SHIPPED_AND_WAITING_DELIVERY,
              S::SHIPPED_AND_WAITING_DELIVERY => S::RECEIVED,
              default => null,
            };
            $nextText = match($curStatus) {
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => 'تم الدفع وجاري التجهيز',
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
