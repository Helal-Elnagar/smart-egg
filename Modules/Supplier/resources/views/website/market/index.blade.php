@extends('supplier::website.partials.master')
@section('title', __('Market Prices'))

@section('header')
  @include('supplier::website.partials.top-header')
@endsection

@section('content')
<div class="container">
    <div class="dashboard-section">
        @include('supplier::website.partials.sidebar')
        
        <div class="dashboard-content">
            <!-- Type Navigation -->
            <ul class="nav nav-tabs mb-4 border-bottom-0">
                <li class="nav-item">
                    <a class="nav-link {{ $type == 'egg' ? 'active fw-bold border-bottom-0' : 'text-muted' }}" href="{{ route('supplier.market.prices', ['product_type' => 'egg']) }}">
                        <i class="las la-egg me-1"></i> {{ __('Eggs') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $type == 'meat' ? 'active fw-bold border-bottom-0' : 'text-muted' }}" href="{{ route('supplier.market.prices', ['product_type' => 'meat']) }}">
                        <i class="las la-drumstick-bite me-1"></i> {{ __('Meat') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $type == 'organics' ? 'active fw-bold border-bottom-0' : 'text-muted' }}" href="{{ route('supplier.market.prices', ['product_type' => 'organics']) }}">
                        <i class="las la-leaf me-1"></i> {{ __('Organics') }}
                    </a>
                </li>
            </ul>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">{{ __('Market Prices') }} - {{ __($type) }}</h3>
            </div>
            
            <form action="{{ route('supplier.market.prices.update') }}" method="POST">
                @csrf
                <input type="hidden" name="product_type" value="{{ $type }}">
                
                <div class="dashboard-table-div">
                    <table class="dashboard-table text-center align-middle">
                        <thead>
                            <tr class="table-head">
                                <th class="text-start p-3" style="min-width: 200px;">{{ __('Product Name') }}</th>
                                @foreach($variants as $variant)
                                    <th style="min-width: 120px;">{{ __($variant->name) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="table-record">
                                    <td class="text-start p-3 fw-bold text-dark">
                                        {{ $product->name }}
                                        <small class="d-block text-muted fw-normal">#{{ $product->id }}</small>
                                    </td>
                                    @foreach($variants as $variant)
                                        @php
                                            // Check if this product has this variant attached FOR THIS SUPPLIER
                                            $pv = $product->variants->where('variant_id', $variant->id)->first();
                                        @endphp
                                        <td class="p-2">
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
                                                <span class="text-muted small fst-italic" title="{{ __('Variant not added') }}">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($variants) + 1 }}" class="py-5 text-center text-muted">
                                        <i class="las la-box-open display-4 d-block mb-3 opacity-50"></i>
                                        {{ __('No products found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->isNotEmpty())
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary px-4 py-2">
                            <i class="las la-check-circle me-1"></i>
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@include('supplier::website.partials.footer')
@endsection
