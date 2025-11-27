@extends('dashboard::layouts.master')

@section('title', __('View Coupon'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('coupon.coupons.index') }}">{{ __('Coupons') }}</a></li>
    <li class="breadcrumb-item active">{{ __('View') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('View Coupon') }} #{{ $item->id }}</h5>
            <a href="{{ route('coupon.coupons.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Code') }}</label>
                    <p class="form-control-plaintext">{{ $item->code }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Minimum Purchase') }}</label>
                    <p class="form-control-plaintext">{{ number_format($item->min_purchase, 2) }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Discount Amount') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->discount_amount)
                            {{ number_format($item->discount_amount, 2) }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Discount Percent') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->discount_percent)
                            {{ $item->discount_percent }}%
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Valid From') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->valid_from)
                            {{ $item->valid_from->format('Y-m-d') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Valid Until') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->valid_until)
                            {{ $item->valid_until->format('Y-m-d') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Usage Times') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->usage_times == 0)
                            <span class="badge bg-secondary">{{ __('Unlimited') }}</span>
                        @else
                            {{ $item->usage_times }}
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Status') }}</label>
                    <p class="form-control-plaintext">
                        @if ($item->is_active)
                            <span class="badge bg-success">{{ __('Active') }}</span>
                        @else
                            <span class="badge bg-danger">{{ __('Inactive') }}</span>
                        @endif
                    </p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Created At') }}</label>
                    <p class="form-control-plaintext">{{ $item->created_at->format('Y-m-d H:i') }}</p>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">{{ __('Updated At') }}</label>
                    <p class="form-control-plaintext">{{ $item->updated_at->format('Y-m-d H:i') }}</p>
                </div>

                <div class="col-12 mt-3">
                    <a href="{{ route('coupon.coupons.edit', $item->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> {{ __('Edit') }}
                    </a>
                    <a href="{{ route('coupon.coupons.index') }}" class="btn btn-secondary">{{ __('Back to List') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection

