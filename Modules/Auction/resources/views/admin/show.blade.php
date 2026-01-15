@extends('dashboard::layouts.master')

@section('content')
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="mb-0">{{ __('Auction Details') }} #{{ $auction->id }}</h3>
            @php
                $statusClass = match ($auction->status) {
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFERS,
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE,
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_CONFIRMATION_AND_PAYMENT,
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PAYMENT_CONFIRMATION_FROM_FINANCE,
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_PROMISSORY_NOTE_APPROVAL,
                    \Modules\Auction\Enums\AuctionStatus::WAITING_FOR_SUPPLIER_ACCEPTANCE => 'bg-warning',
                    \Modules\Auction\Enums\AuctionStatus::PAID_AND_PROCESSING,
                    \Modules\Auction\Enums\AuctionStatus::SHIPPING,
                    \Modules\Auction\Enums\AuctionStatus::SHIPPED_AND_WAITING_DELIVERY => 'bg-primary',
                    \Modules\Auction\Enums\AuctionStatus::PROCESSED,
                    \Modules\Auction\Enums\AuctionStatus::RECEIVED => 'bg-success',
                    \Modules\Auction\Enums\AuctionStatus::CLOSED => 'bg-secondary',
                    default => 'bg-secondary',
                };
            @endphp
            <span class="badge {{ $statusClass }}">{{ $auction->status?->label() }}</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>{{ __('Organization') }}:</strong> {{ $auction->organization?->name ?? $auction->organization?->full_name }}</p>
                    @php
                        $types = is_array($auction->product_type) ? $auction->product_type : ($auction->product_type ? [$auction->product_type] : []);
                        $typeLabel = $types ? implode(', ', array_map(fn($t) => __($t), $types)) : '-';
                    @endphp
                    <p><strong>{{ __('Product Type') }}:</strong> {{ $typeLabel }}</p>
                    <p><strong>{{ __('Notes') }}:</strong> {{ $auction->notes }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>{{ __('Payment Method') }}:</strong>
                        @if($auction->bank)
                            {{ __('Bank') }} - {{ $auction->bank->name }}
                        @else
                            {{ $auction->paymentMethod->name ?? '-' }}
                        @endif
                    </p>
                    @if($auction->company)
                        <p><strong>{{ __('Company') }}:</strong> {{ $auction->company->name }}</p>
                    @endif
                    <p><strong>{{ __('Delivery Duration') }}:</strong> {{ $auction->delivery_duration }} {{ __('days') }}</p>
                    <p><strong>{{ __('Total') }}:</strong> {{ number_format((float)$auction->total_amount, 2) }}</p>
                </div>
            </div>

            <h4 class="mt-4">{{ __('Items') }}</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Variant') }}</th>
                        <th>{{ __('Quantity') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auction->items as $item)
                        <tr>
                            <td>{{ $item->product->name ?? 'N/A' }}</td>
                            <td>{{ $item->variant->name ?? '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <h4 class="mt-4">{{ __('Offers') }}</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>{{ __('Supplier') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($auction->offers as $offer)
                        <tr>
                            <td>{{ $offer->supplier->name ?? $offer->supplier->full_name ?? '-' }}</td>
                            <td>{{ $offer->price }}</td>
                            @php
                                $offerClass = match ($offer->status) {
                                    'accepted' => 'bg-success',
                                    'rejected' => 'bg-danger',
                                    'pending' => 'bg-warning',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <td><span class="badge {{ $offerClass }}">{{ __($offer->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
