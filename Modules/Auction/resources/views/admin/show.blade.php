@extends('dashboard::layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>{{ __('Auction Details') }} #{{ $auction->id }}</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Organization:</strong> {{ $auction->organization?->name ?? $auction->organization?->full_name }}</p>
                    <p><strong>Status:</strong> {{ $auction->status->label() }}</p>
                    <p><strong>Product Type:</strong> {{ $auction->product_type }}</p>
                    <p><strong>Notes:</strong> {{ $auction->notes }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Payment Method:</strong> {{ $auction->paymentMethod->name }}</p>
                    <p><strong>Delivery Duration:</strong> {{ $auction->delivery_duration }} days</p>
                </div>
            </div>

            <h4 class="mt-4">{{ __('Items') }}</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Quantity</th>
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
                        <th>Supplier</th>
                        <th>Price</th>
                        <th>Status</th>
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
