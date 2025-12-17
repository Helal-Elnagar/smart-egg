@extends('dashboard::layouts.master')

@section('title', __('Market Observation'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Market Observation') }}</li>
@endsection

@section('content')

<!-- Type Navigation -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $type == 'egg' ? 'active' : '' }}" href="{{ route('product.market.observation', ['product_type' => 'egg']) }}">
            <i class="bi bi-egg me-1"></i> {{ __('Eggs') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $type == 'meat' ? 'active' : '' }}" href="{{ route('product.market.observation', ['product_type' => 'meat']) }}">
            <i class="bi bi-basket me-1"></i> {{ __('Meat') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $type == 'organics' ? 'active' : '' }}" href="{{ route('product.market.observation', ['product_type' => 'organics']) }}">
            <i class="bi bi-flower1 me-1"></i> {{ __('Organics') }}
        </a>
    </li>
</ul>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary">
            <i class="bi bi-eye me-2"></i> {{ __('Market Observation') }} - {{ __($type) }}
        </h5>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-start p-3" style="min-width: 200px;">{{ __('Product Name') }}</th>
                        @foreach($variants as $variant)
                            <th style="min-width: 120px;">{{ __($variant->name) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="text-start p-3 fw-bold text-dark">
                                {{ $product->name }}
                                <small class="d-block text-muted fw-normal">#{{ $product->id }}</small>
                            </td>
                            @foreach($variants as $variant)
                                @php
                                    // Check if this product has this variant attached
                                    $pv = $product->variants->where('variant_id', $variant->id)->first();
                                    
                                    // Determine trend
                                    $trend = 'flat';
                                    $prevPrice = null;
                                    
                                    if ($pv && $pv->priceHistory && $pv->priceHistory->count() >= 2) {
                                        $current = $pv->priceHistory[0]; // Latest
                                        $previous = $pv->priceHistory[1]; // Before Latest
                                        
                                        if ($current->price > $previous->price) {
                                            $trend = 'up';
                                        } elseif ($current->price < $previous->price) {
                                            $trend = 'down';
                                        }
                                        $prevPrice = $previous->price;
                                    } elseif ($pv && $pv->priceHistory && $pv->priceHistory->count() == 1) {
                                        $trend = 'new';
                                    }
                                @endphp
                                <td class="p-2 {{ $pv ? 'bg-white' : 'bg-light' }}">
                                    @if($pv)
                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                            <span class="fw-bold fs-6">{{ $pv->price }} <small class="text-muted">{{ __('SAR') }}</small></span>
                                            
                                            <div class="mt-1">
                                                @if($trend == 'up')
                                                    <span class="badge bg-danger-subtle text-danger rounded-pill">
                                                        <i class="bi bi-arrow-up-short"></i>
                                                        @if($prevPrice) {{ number_format($pv->price - $prevPrice, 2) }} @endif
                                                    </span>
                                                @elseif($trend == 'down')
                                                    <span class="badge bg-success-subtle text-success rounded-pill">
                                                        <i class="bi bi-arrow-down-short"></i>
                                                        @if($prevPrice) {{ number_format($prevPrice - $pv->price, 2) }} @endif
                                                    </span>
                                                @elseif($trend == 'new')
                                                    <span class="badge bg-info-subtle text-info rounded-pill" style="font-size: 0.65rem;">{{ __('New') }}</span>
                                                @else
                                                    <span class="text-muted small"><i class="bi bi-dash"></i></span>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($variants) + 1 }}" class="py-5 text-center text-muted">
                                <i class="bi bi-box-seam display-6 d-block mb-3 opacity-50"></i>
                                {{ __('No products found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
