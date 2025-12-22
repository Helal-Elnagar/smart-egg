@extends('dashboard::layouts.master')

@section('content')
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h3 class="mb-0">{{ __('Auction Details') }} #{{ $auction->id }}</h3>
            <span class="badge bg-secondary">{{ $auction->status?->label() }}</span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>{{ __('Organization') }}:</strong> {{ $auction->organization?->name ?? $auction->organization?->full_name }}</p>
                    <p><strong>{{ __('Product Type') }}:</strong> {{ $auction->product_type }}</p>
                    <p><strong>{{ __('Notes') }}:</strong> {{ $auction->notes }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>{{ __('Payment Method') }}:</strong> {{ $auction->paymentMethod->name }}</p>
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
                            <td>{{ $offer->supplier->name ?? $offer->supplier->full_name }}</td>
                            <td>{{ $offer->price }}</td>
                            <td>{{ $offer->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
