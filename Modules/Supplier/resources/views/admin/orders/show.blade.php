@extends('dashboard::layouts.master')

@section('title', __('Supplier Order Details') . ' #' . $auction->id)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.supplier-orders.index') }}">{{ __('Supplier Orders') }}</a>
    </li>
    <li class="breadcrumb-item active">#{{ $auction->id }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                {{ __('Order Details') }} #{{ $auction->id }}
            </h5>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-secondary">
                    {{ $auction->status?->label() }}
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>{{ __('Round Number') }}:</strong> #{{ $auction->id }}</p>
                    <p><strong>{{ __('Round Creation Date and Time') }}:</strong> {{ $auction->created_at?->format('Y/m/d') }}</p>
                    <p>
                        <strong>{{ __('Payment Method') }}:</strong>
                        @if($auction->bank)
                            {{ __('Bank') }} - {{ $auction->bank->name }}
                        @else
                            {{ $auction->paymentMethod->name ?? __('Not Specified') }}
                        @endif
                    </p>
                    @if($auction->company)
                        <p><strong>{{ __('Company') }}:</strong> {{ $auction->company->name }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    @if($auction->ratings->isNotEmpty())
                        <div class="mb-3">
                            <h6 class="mb-2">{{ __('Rating') }}</h6>
                            @foreach($auction->ratings as $rating)
                                <div class="mb-1">
                                    <span class="fw-bold me-2">{{ __($rating->rated_type) }}</span>
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $rating->rating ? '-fill text-warning' : '' }}"></i>
                                    @endfor
                                    @if($rating->comment)
                                        <span class="ms-2 text-muted">{{ $rating->comment }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <h6 class="mb-2">{{ __('Order Status') }}</h6>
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

                        if ($checkStatus === AuctionStatus::PROPSAL_SENT && !$isMyOfferSent) {
                            return false;
                        }

                        return $currentIndex >= $checkIndex;
                    };
                @endphp
                <ul class="list-inline mb-0">
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Waiting for Quotes') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::PROPSAL_SENT) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Price Offer Sent') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Waiting for Offer Acceptance') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Waiting for Confirmation and Payment') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Waiting for Payment Confirmation from Finance') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Waiting for Promissory Note Approval') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Paid and Processing') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::PROCESSED) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Processed') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::SHIPPING) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Shipping') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::SHIPPED_AND_WAITING_DELIVERY) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Shipped and Waiting Delivery') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::RECEIVED) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Received') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::CLOSED) ? 'bg-primary' : 'bg-light text-muted' }}">
                            {{ __('Closed') }}
                        </span>
                    </li>
                    <li class="list-inline-item mb-2">
                        <span class="badge {{ $isActive(\Modules\Auction\Enums\AuctionStatus::CANCELLED) ? 'bg-danger' : 'bg-light text-muted' }}">
                            {{ __('Cancelled') }}
                        </span>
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
                <div class="mb-4">
                    <form id="update-status-form" action="{{ route('supplier.website.auctions.status', $auction->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="{{ $nextStatus->value }}">
                        <button type="button" class="btn btn-primary" id="open-update-status-modal-btn">
                            {{ $nextText }}
                        </button>
                    </form>
                </div>
            @endif

            @if($auction->closed_at)
                <div class="mb-3">
                    <h6 class="mb-1">{{ __('Closing Date') }}</h6>
                    <p class="mb-0">{{ $auction->closed_at->format('Y/m/d H:i') }}</p>
                </div>
            @endif

            <div class="mb-3">
                <h6 class="mb-1">{{ __('Delivery Address') }}</h6>
                @if($auction->address)
                    <p class="mb-0">{{ $auction->address->name ?? '' }}</p>
                    <p class="mb-0">{{ $auction->address->address ?? '' }}</p>
                    <p class="mb-0">{{ $auction->address->phone ?? '' }}</p>
                    @if($auction->address->lat && $auction->address->lang)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $auction->address->lat }},{{ $auction->address->lang }}" target="_blank" class="d-inline-flex align-items-center gap-1 mt-2 text-primary">
                            <i class="bi bi-geo-alt"></i> {{ __('Show on Map') }}
                        </a>
                    @endif
                @else
                    <p class="mb-0 text-muted">{{ __('Not Specified') }}</p>
                @endif
            </div>

            <div class="mb-3">
                <h6 class="mb-1">{{ __('Notes and Conditions') }}</h6>
                <p class="mb-0">{{ $auction->notes ?? __('No notes') }}</p>
            </div>

            @if($auction->cancellation_status === 'pending')
                @php
                    $reasonText = trim(($auction->reason ? $auction->reason->getTranslation('name', app()->getLocale()) : '') . ($auction->reason && $auction->reason_notes ? ' - ' : '') . ($auction->reason_notes ?? ''));
                @endphp
                <div class="mb-3">
                    <h6 class="mb-2">{{ __('طلب إلغاء المزاد') }}</h6>
                    <p class="mb-2">{{ $reasonText ?: __('لا يوجد سبب محدد') }}</p>
                    <div class="d-flex gap-2">
                        <form id="approve-cancel-form" action="{{ route('supplier.website.auctions.cancel.approve', $auction->id) }}" method="POST">
                            @csrf
                            <button type="button" class="btn btn-success" id="open-approve-cancel-modal-btn">
                                {{ __('موافقة على الإلغاء') }}
                            </button>
                        </form>
                        <form id="reject-cancel-form" action="{{ route('supplier.website.auctions.cancel.reject', $auction->id) }}" method="POST">
                            @csrf
                            <button type="button" class="btn btn-danger" id="open-reject-cancel-modal-btn">
                                {{ __('رفض طلب الإلغاء') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            @if($auction->status === \Modules\Auction\Enums\AuctionStatus::CANCELLED && ($auction->reason || $auction->reason_notes))
                @php
                    $reasonText = trim(($auction->reason ? $auction->reason->getTranslation('name', app()->getLocale()) : '') . ($auction->reason && $auction->reason_notes ? ' - ' : '') . ($auction->reason_notes ?? ''));
                @endphp
                <div class="mb-3">
                    <h6 class="mb-1">{{ __('Cancellation Reason') }}</h6>
                    <p class="mb-0">{{ $reasonText ?: __('Not Specified') }}</p>
                </div>
            @endif

            @if($auction->status === \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE && $myOffer)
                <div class="mb-4">
                    <h6 class="mb-2">{{ __('Sent Price Offer') }}</h6>
                    @foreach($myOffer->items as $offerItem)
                        <div class="border rounded p-2 mb-2 d-flex">
                            <div class="me-3">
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
                                <img src="{{ $variantImage ?? $offerItem->product->image_url ?? asset('images/01.png') }}" alt="" style="width:80px;height:80px;object-fit:cover;">
                            </div>
                            <div>
                                <h6 class="mb-1">
                                    {{ $offerItem->product->name }}
                                    @if($offerItem->variant)
                                        - {{ __($offerItem->variant->name) }}
                                    @endif
                                </h6>
                                <div class="text-muted small mb-1">
                                    {{ __($offerItem->product->product_type) }}
                                    @if($offerItem->variant)
                                        • {{ __($offerItem->variant->name) }}
                                    @endif
                                </div>
                                <div class="small">
                                    <span class="me-3">{{ __('Required Quantity') }}: {{ $offerItem->quantity }}</span>
                                    <span>{{ __('Offered Price') }}: {{ number_format($offerItem->price, 2) }} {{ __('SAR') }}</span>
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
                <div class="mb-4">
                    <h6 class="mb-2">{{ __('Cost Details') }}</h6>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <tr>
                                <th style="width:40%">{{ __('Total Products Cost') }}</th>
                                <td>{{ number_format($base, 2) }} {{ __('SAR') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Total Shipping Fees') }}</th>
                                <td>{{ number_format($shippingFees, 2) }} {{ __('SAR') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('VAT') }}</th>
                                <td>{{ number_format($vatAmount, 2) }} {{ __('SAR') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Total Cost After Tax') }}</th>
                                <td>{{ number_format($totalDue, 2) }} {{ __('SAR') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Shipping Company') }}</th>
                                <td>{{ $shippingCompany?->name ?? __('Not Specified') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('Insurance Company') }}</th>
                                <td>{{ $insuranceCompany?->name ?? __('Not Specified') }}</td>
                            </tr>
                        </table>
                    </div>
                    @if($myOffer->notes)
                        <div class="mt-2">
                            <strong>{{ __('notes') }}:</strong>
                            <p class="mb-0">{{ $myOffer->notes }}</p>
                        </div>
                    @endif
                </div>
            @endif

            @if($auction->status !== \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)
                <div class="mb-4">
                    <h6 class="mb-2">{{ __('Products') }}</h6>
                    @foreach($auction->items as $item)
                        <div class="border rounded p-2 mb-2 d-flex">
                            <div class="me-3">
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
                                <img src="{{ $variantImage ?? $item->product->image_url ?? asset('images/01.png') }}" alt="" style="width:80px;height:80px;object-fit:cover;">
                            </div>
                            <div>
                                <h6 class="mb-1">
                                    {{ $item->product->name }}
                                    @if($item->variant)
                                        - {{ __($item->variant->name) }}
                                    @endif
                                </h6>
                                <div class="text-muted small mb-1">
                                    {{ __($item->product->product_type) }}
                                    @if($item->variant)
                                        • {{ __($item->variant->name) }}
                                    @endif
                                </div>
                                <div class="small">
                                    <span>{{ __('Required Quantity') }}: {{ $item->quantity }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($auction->media->count() > 0)
                <div class="mb-3">
                    <h6 class="mb-2">{{ __('Attachments') }}</h6>
                    @foreach($auction->media as $media)
                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                            <span>{{ $media->file_name }}</span>
                            <a href="{{ $media->getUrl() }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                {{ __('Download') }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <div class="modal fade" id="updateStatusConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Confirm Status Update') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">{{ __('Are you sure to update status?') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إلغاء') }}</button>
                    <button type="button" class="btn btn-primary" id="confirmUpdateStatusBtn">{{ __('تأكيد') }}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="approveCancelConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('موافقة على الإلغاء') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('إغلاق') }}"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">{{ __('هل أنت متأكد من الموافقة على طلب الإلغاء؟') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إلغاء') }}</button>
                    <button type="button" class="btn btn-success" id="confirmApproveCancelBtn">{{ __('تأكيد') }}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="rejectCancelConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('رفض طلب الإلغاء') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('إغلاق') }}"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">{{ __('هل أنت متأكد من رفض طلب الإلغاء؟') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('إلغاء') }}</button>
                    <button type="button" class="btn btn-danger" id="confirmRejectCancelBtn">{{ __('تأكيد') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('update-status-form');
    var openBtn = document.getElementById('open-update-status-modal-btn');
    var confirmBtn = document.getElementById('confirmUpdateStatusBtn');
    var modalEl = document.getElementById('updateStatusConfirmModal');

    if (!form || !openBtn || !confirmBtn || !modalEl || typeof bootstrap === 'undefined') {
        return;
    }

    var modal = new bootstrap.Modal(modalEl);

    openBtn.addEventListener('click', function (e) {
        e.preventDefault();
        modal.show();
    });

    confirmBtn.addEventListener('click', function () {
        modal.hide();
        form.submit();
    });

    var approveForm = document.getElementById('approve-cancel-form');
    var approveOpenBtn = document.getElementById('open-approve-cancel-modal-btn');
    var approveModalEl = document.getElementById('approveCancelConfirmModal');
    var approveConfirmBtn = document.getElementById('confirmApproveCancelBtn');

    var rejectForm = document.getElementById('reject-cancel-form');
    var rejectOpenBtn = document.getElementById('open-reject-cancel-modal-btn');
    var rejectModalEl = document.getElementById('rejectCancelConfirmModal');
    var rejectConfirmBtn = document.getElementById('confirmRejectCancelBtn');

    if (approveForm && approveOpenBtn && approveModalEl && approveConfirmBtn) {
        var approveModal = new bootstrap.Modal(approveModalEl);
        approveOpenBtn.addEventListener('click', function (e) {
            e.preventDefault();
            approveModal.show();
        });
        approveConfirmBtn.addEventListener('click', function () {
            approveModal.hide();
            approveForm.submit();
        });
    }

    if (rejectForm && rejectOpenBtn && rejectModalEl && rejectConfirmBtn) {
        var rejectModal = new bootstrap.Modal(rejectModalEl);
        rejectOpenBtn.addEventListener('click', function (e) {
            e.preventDefault();
            rejectModal.show();
        });
        rejectConfirmBtn.addEventListener('click', function () {
            rejectModal.hide();
            rejectForm.submit();
        });
    }
});
</script>
@endpush
