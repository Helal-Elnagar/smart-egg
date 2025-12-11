@extends('dashboard::layouts.master')

@section('title', __('Product Prices'))

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a></li>
<li class="breadcrumb-item active">{{ __('Product Prices') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Product Prices') }} - {{ $product->name }}</h5>
        <a href="{{ route('product.products.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
    </div>
    <div class="card-body">
        @php($unitPrices = $product->prices->where('packaging_id', null)->keyBy('unit_id'))
        <form action="{{ route('product.products.prices.units.update', $product->id) }}" method="post">
            @csrf
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Unit') }}</th>
                            <th>{{ __('Base Price') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($product->units as $u)
                            <tr>
                                <td>{{ $u->id }}</td>
                                <td>{{ $u->name }}</td>
                                <td style="max-width: 220px;">
                                    <input type="number" name="prices[{{ $u->id }}]" step="0.01" min="0" class="form-control"
                                           value="{{ old('prices.'.$u->id, optional($unitPrices->get($u->id))->price) }}" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">{{ __('No Units Assigned') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary" type="submit">
                    <i class="bi bi-check-circle me-1"></i> {{ __('Save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
