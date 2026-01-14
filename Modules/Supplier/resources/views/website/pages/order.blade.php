@extends('supplier::website.partials.master')
@section('title', __('Smart Egg / Order Details'))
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
              <i class="las la-arrow-right dashboard-title-icon"></i> {{ __('Order Details') }} #{{ $auction->id }}
            </h2>
            <!-- send-proposal modal -->
            @php
              $canSendOffer = ($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS && ! $myOffer && (!isset($offerWindowExpired) || !$offerWindowExpired))
                || ($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && ! $myOffer && ! $auction->supplier_id);
            @endphp
            @if($canSendOffer)
              <button type="button" class="send-proposal-btn" data-toggle="modal" data-target="#sendProposalModal">
                  {{ __('Send Price Offer') }}
              </button>
            @endif

            @include('supplier::website.pages.partials.price_offer_modal')
          </div>
          <ul class="order-list order-list-block">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> {{ __('Round Number') }} </label> #{{ $auction->id }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> {{ __('Round Creation Date and Time') }} </label> {{ $auction->created_at->format('Y/m/d') }}
            </li>
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> {{ __('Payment Method') }} </label>
              @if($auction->bank)
                {{ __('Bank') }} - {{ $auction->bank->name }}
              @else
                {{ $auction->paymentMethod->name ?? __('Not Specified') }}
              @endif
            </li>
            @if($auction->company)
            <li>
              <label class="order-label">
                <i class="las la-building order-list-icon"></i> {{ __('Company') }} </label> {{ $auction->company->name }}
            </li>
            @endif
          </ul>

          @if($auction->ratings->isNotEmpty())
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-star order-list-icon"></i> {{ __('Rating') }} </label>
              @foreach($auction->ratings as $rating)
              <div style="margin-top: 5px;">
                  <span class="order-text" style="font-weight: bold; margin-left: 10px;"> {{ __($rating->rated_type) }} </span>
                  @for($i = 1; $i <= 5; $i++)
                      <i class="las la-star" style="color: {{ $i <= $rating->rating ? '#FFC107' : '#e4e5e9' }};"></i>
                  @endfor
                  @if($rating->comment)
                      <p class="order-text" style="display:inline; margin-right: 10px;"> {{ $rating->comment }} </p>
                  @endif
              </div>
              @endforeach
          </div>
          @endif

          <div class="order-status-block">
              <label class="order-label">
              <i class="las la-tag order-list-icon"></i> {{ __('Order Status') }} </label>
            <ul class="linked-list">
              @php
                use Modules\Auction\Enums\AuctionStatus;
                $status = isset($supplierCopy) && $supplierCopy ? $supplierCopy->status : $auction->status;
                $isMyOfferSent = $myOffer ? true : false;

                $statusOrder = [
                    AuctionStatus::WAITING_FOR_OFFERS->value,
                    AuctionStatus::PROPSAL_SENT->value,
                    AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE->value,
                    AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT->value,
                    AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE->value,
                    AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL->value,
                    AuctionStatus::PAID_AND_PROCESSING->value,
                    AuctionStatus::PROCESSED->value,
                    AuctionStatus::SHIPPING->value,
                    AuctionStatus::SHIPPED_AND_WAITING_DELIVERY->value,
                    AuctionStatus::RECEIVED->value,
                    AuctionStatus::CLOSED->value,
                ];

                $currentStatusValue = $status instanceof AuctionStatus ? $status->value : $status;
                $currentIndex = array_search($currentStatusValue, $statusOrder);

                $isActive = function($checkStatus) use ($currentIndex, $statusOrder, $isMyOfferSent, $status) {
                    if ($status === AuctionStatus::CANCELLED || $status === 'cancelled') {
                         return $checkStatus === AuctionStatus::CANCELLED;
                    }
                    if ($checkStatus === AuctionStatus::CANCELLED) return false;

                    if ($currentIndex === false) return false;

                    $checkValue = $checkStatus instanceof AuctionStatus ? $checkStatus->value : $checkStatus;
                    $checkIndex = array_search($checkValue, $statusOrder);

                    if ($checkIndex === false) return false;

                    // Special case for Proposal Sent
                    if ($checkStatus === AuctionStatus::PROPSAL_SENT && !$isMyOfferSent) {
                        return false;
                    }

                    return $currentIndex >= $checkIndex;
                };
              @endphp
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Waiting for Quotes') }}
                @if((in_array($status, [\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS, \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE], true)) && !$isMyOfferSent && isset($offerRemaining) && !($offerWindowExpired ?? false))
                  <span class="price-note"> {{ __('Remaining :time for round end', ['time' => $offerRemaining]) }} </span>
                @endif
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Price Offer Sent') }}
                @if($status === \Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT)
                  @isset($offerCreatedText)
                    <span> {{ $offerCreatedText }} </span>
                  @endisset
                @endif
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Waiting for Offer Acceptance') }}
                @if($status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $isMyOfferSent && isset($acceptanceRemaining))
                    <span class="price-note"> {{ __('Remaining :time for cancellation', ['time' => $acceptanceRemaining]) }} </span>
                @endif
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Waiting for Confirmation and Payment') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Waiting for Payment Confirmation from Finance') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Waiting for Promissory Note Approval') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Paid and Processing') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::PROCESSED) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Processed') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::SHIPPING) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Shipping') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::SHIPPED_AND_WAITING_DELIVERY) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Shipped and Waiting Delivery') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::RECEIVED) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Received') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::CLOSED) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Closed') }}
              </li>
              <li class="{{ $isActive(\Modules\Auction\Enums\AuctionStatus::CANCELLED) ? 'active' : '' }}">
                <i class="las la-check linked-list-icon"></i> {{ __('Cancelled') }}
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
              S::WAITING_FOR_CONFIRMATION_AND_PAYMENT => __('Paid and Processing'),
              S::WAITING_FOR_PROMISSORY_NOTE_APPROVAL => __('Promissory Note Approval'),
              S::PAID_AND_PROCESSING => __('Processed'),
              S::PROCESSED => __('Shipping'),
              S::SHIPPING => __('Shipped and Waiting Delivery'),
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
              <i class="las la-calendar-check order-list-icon"></i> {{ __('Closing Date') }} </label>
            <p class="order-text"> {{ $auction->closed_at->format('Y/m/d H:i') }} </p>
          </div>
          @endif
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-truck order-list-icon"></i> {{ __('Delivery Address') }} </label>
            @if($auction->address)
            <p class="order-text"> {{ $auction->address->name ?? '' }} </p>
            <p class="order-text"> {{ $auction->address->address ?? '' }} </p>
            <p class="order-text"> {{ $auction->address->phone ?? '' }} </p>
            @if($auction->address->lat && $auction->address->lang)
              <a href="https://www.google.com/maps/search/?api=1&query={{ $auction->address->lat }},{{ $auction->address->lang }}" target="_blank" class="map-link" style="display: inline-flex; align-items: center; gap: 5px; color: #d6b02e; margin-top: 10px;">
                  <i class="las la-map-marker"></i> {{ __('Show on Map') }}
              </a>
            @endif
            @else
            <p class="order-text"> {{ __('Not Specified') }} </p>
          @endif
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-comment order-list-icon"></i> {{ __('Notes and Conditions') }} </label>
            <p class="order-text"> {{ $auction->notes ?? __('No notes') }} </p>
          </div>
          @if($auction->status === \Modules\Auction\Enums\AuctionStatus::CANCELLED && ($auction->reason || $auction->reason_notes))
          @php
            $reasonText = trim(($auction->reason ? $auction->reason->getTranslation('name', app()->getLocale()) : '') . ($auction->reason && $auction->reason_notes ? ' - ' : '') . ($auction->reason_notes ?? ''));
          @endphp
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-ban order-list-icon"></i> {{ __('Cancellation Reason') }} </label>
            <p class="order-text"> {{ $reasonText ?: __('Not Specified') }} </p>
          </div>
          @endif

          @if($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $myOffer)
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-boxes order-list-icon"></i> {{ __('Sent Price Offer') }} </label>
            @foreach($myOffer->items as $offerItem)
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  @php
                    $variantImage = null;
                    if ($offerItem->variant) {
                        $baseVariant = \Modules\Product\Models\ProductVariant::query()
                            ->where('product_id', $offerItem->product_id)
                            ->where('variant_id', $offerItem->variant_id)
                            ->whereNull('supplier_id')
                            ->orderByDesc('id')
                            ->first();
                        $variantImage = $baseVariant?->image;
                    }
                  @endphp
                  <img class="img-responsive" src="{{ $variantImage ?? $offerItem->product->image_url ?? asset('images/01.png') }}" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> {{ $offerItem->product->name }} @if($offerItem->variant) - {{ __($offerItem->variant->name) }} @endif </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> {{ __($offerItem->product->product_type) }}
                    </li>
                    @if($offerItem->variant)
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> {{ __($offerItem->variant->name) }}
                    </li>
                    @endif
                  </ul>
                  <div class="product-det">
                    <ul class="product-details-list">
                      <li class="product-details-list-label"> {{ __('Required Quantity') }} </li>
                      <li> {{ $offerItem->quantity }} </li>
                    </ul>
                    <ul class="product-details-list">
                      <li class="product-details-list-label"> {{ __('Offered Price') }} </li>
                      <li> {{ number_format($offerItem->price, 2) }} {{ __('SAR') }} </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif

          @if($myOffer)
          @php
              $base = (float) ($myOffer->price ?? 0.0);
              $shippingCompany = \Modules\Company\App\Models\Company::find($myOffer->shipping_company_id);
              $insuranceCompany = \Modules\Company\App\Models\Company::find($myOffer->insurance_company_id);
              $shippingFees = ($shippingCompany && $shippingCompany->type === \Modules\Company\App\Models\Company::TYPE_SHIPPING) ? (float) $shippingCompany->fees : 0.0;
              $minOrder = (float) setting('fees_minimum_order', 0);
              $subtotal = $base + $shippingFees;
              $minAdjust = ($minOrder > 0 && $subtotal < $minOrder) ? round($minOrder - $subtotal, 2) : 0.0;
              $vatPercent = (float) setting('fees_vat_percent', 15);
              $vatAmount = round((($base + $minAdjust) * $vatPercent) / 100, 2);
              $totalDue = $subtotal + $minAdjust + $vatAmount;
          @endphp
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-calculator order-list-icon"></i> {{ __('Cost Details') }} </label>
            <ul class="total-list">
              <li>
                <span class="total-list-text"> {{ __('Total Products Cost') }} </span>
                <span class="total-list-text"> {{ number_format($base, 2) }} {{ __('SAR') }} </span>
              </li>
              <li>
                <span class="total-list-text"> {{ __('Total Shipping Fees') }} </span>
                <span class="total-list-text"> {{ number_format($shippingFees, 2) }} {{ __('SAR') }} </span>
              </li>
              <li>
                <span class="total-list-text"> {{ __('VAT') }} </span>
                <span class="total-list-text"> {{ number_format($vatAmount, 2) }} {{ __('SAR') }} </span>
              </li>
              <li>
                <span class="total-list-text"> {{ __('Total Cost After Tax') }} </span>
                <span class="total-list-text"> {{ number_format($totalDue, 2) }} {{ __('SAR') }} </span>
              </li>
              <li>
                <span class="total-list-text"> {{ __('Shipping Company') }} </span>
                <span class="total-list-text"> {{ $shippingCompany?->name ?? __('Not Specified') }} </span>
              </li>
              <li>
                <span class="total-list-text"> {{ __('Insurance Company') }} </span>
                <span class="total-list-text"> {{ $insuranceCompany?->name ?? __('Not Specified') }} </span>
              </li>
            </ul>
            <br>
            @if($myOffer->notes)
             <span class="total-list-text"> {{ __('notes') }} </span>
            <p class="order-text" style="margin-top: 10px;"> {{ $myOffer->notes }} </p>
            @endif
          </div>
          @endif

          @if($auction->status !== \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-boxes order-list-icon"></i> {{ __('Products') }} </label>
            @foreach($auction->items as $item)
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  @php
                    $variantImage = null;
                    if ($item->variant) {
                        $baseVariant = \Modules\Product\Models\ProductVariant::query()
                            ->where('product_id', $item->product_id)
                            ->where('variant_id', $item->variant_id)
                            ->whereNull('supplier_id')
                            ->orderByDesc('id')
                            ->first();
                        $variantImage = $baseVariant?->image;
                    }
                  @endphp
                  <img class="img-responsive" src="{{ $variantImage ?? $item->product->image_url ?? asset('images/01.png') }}" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> {{ $item->product->name }} @if($item->variant) - {{ __($item->variant->name) }} @endif </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> {{ __($item->product->product_type) }}
                    </li>
                    @if($item->variant)
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> {{ __($item->variant->name) }}
                    </li>
                    @endif
                  </ul>
                  <ul class="product-details-list">
                    <li class="product-details-list-label"> {{ __('Required Quantity') }} </li>
                    <li> {{ $item->quantity }} </li>
                  </ul>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif
          @php
              $fees_shipping = $auction->fees_shipping ?? 0;
              $fees_purchase = $auction->fees_purchase ?? 0;
              $fees_financial_operations = $auction->fees_financial_operations ?? 0;
              $fees_minimum_adjustment = $auction->fees_minimum_adjustment ?? 0;
              $fees_vat = $auction->fees_vat ?? 0;
              $total_amount = $auction->total_amount ?? 0;
              $items_total = $total_amount - $fees_vat - $fees_shipping - $fees_purchase - $fees_financial_operations - $fees_minimum_adjustment;
          @endphp
          @if($total_amount > 0)
          <div class="order-status-block">
          <ul class="total-list">
            <li>
              <span class="total-list-text"> {{ __('Total Cost') }} </span>
              <span class="total-list-text"> {{ number_format($items_total, 2) }} {{ __('SAR') }} </span>
            </li>
            <li>
              <span class="total-list-text"> {{ __('Total Shipping Fees') }} </span>
              <span class="total-list-text"> {{ number_format($fees_shipping, 2) }} {{ __('SAR') }} </span>
            </li>
            <li>
              <span class="total-list-text"> {{ __('VAT') }} </span>
              <span class="total-list-text"> {{ number_format($fees_vat, 2) }} {{ __('SAR') }} </span>
            </li>
            <li>
              <span class="total-list-text"> {{ __('Total Cost After Tax') }} </span>
              <span class="total-list-text"> {{ number_format($total_amount, 2) }} {{ __('SAR') }} </span>
            </li>
            <li>
              <span class="total-list-text"> {{ __('Total Due') }} </span>
              <span class="total-list-text"> {{ number_format($total_amount, 2) }} {{ __('SAR') }} </span>
            </li>
          </ul>
        </div>
        @endif
        @if($auction->media->count() > 0)
        <div class="order-status-block">
          <label class="order-label">
            <i class="las la-file order-list-icon"></i> {{ __('Attachments') }} </label>
          @foreach($auction->media as $media)
          <div class="attachment-bar">
            <div class="attachment-details">
              <span class="order-text"> {{ $media->file_name }} </span>
            </div>
            <a href="{{ $media->getUrl() }}" target="_blank" class="download-link"> {{ __('Download') }} </a>
          </div>
          @endforeach
        </div>
        @endif
      
        </div>
        
      </div>
    </div>
    @include('supplier::website.partials.footer')
@endsection
