@extends('dashboard::layouts.master')

@section('title', __('Market Prices'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Market Prices') }}</li>
@endsection

@section('content')

<!-- Type Navigation -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $type == 'egg' ? 'active' : '' }}" href="{{ route('product.market.prices', ['product_type' => 'egg']) }}">
            <i class="bi bi-egg me-1"></i> {{ __('Eggs') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $type == 'meat' ? 'active' : '' }}" href="{{ route('product.market.prices', ['product_type' => 'meat']) }}">
            <i class="bi bi-basket me-1"></i> {{ __('Meat') }}
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $type == 'organics' ? 'active' : '' }}" href="{{ route('product.market.prices', ['product_type' => 'organics']) }}">
            <i class="bi bi-flower1 me-1"></i> {{ __('Organics') }}
        </a>
    </li>
</ul>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary">
            <i class="bi bi-graph-up me-2"></i> {{ __('Market Prices') }} - {{ __($type) }}
        </h5>
    </div>
    
    <div class="card-body p-0">
        <form action="{{ route('product.market.prices.update') }}" method="POST">
            @csrf
            <input type="hidden" name="product_type" value="{{ $type }}">
            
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
                                    @endphp
                                    <td class="p-2 {{ $pv ? 'bg-white' : 'bg-light' }}">
                                        @if($pv)
                                            <div class="input-group input-group-sm">
                                                <input type="number" 
                                                       step="0.01" 
                                                       name="prices[{{ $product->id }}][{{ $variant->id }}]" 
                                                       value="{{ $pv->price }}" 
                                                       class="form-control text-center fw-bold text-primary border-primary bg-opacity-10"
                                                       placeholder="-"
                                                >
                                                <span class="input-group-text bg-white border-start-0 text-muted">{{ __('SAR') }}</span>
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

            @if($products->isNotEmpty())
                <div class="card-footer bg-white p-3 text-end sticky-bottom shadow-lg border-top">
                    <button type="submit" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ __('Save Changes') }}
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>

@endsection
