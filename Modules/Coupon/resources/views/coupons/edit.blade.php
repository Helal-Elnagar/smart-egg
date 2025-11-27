@extends('dashboard::layouts.master')

@section('title', __('Edit Coupon'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('coupon.coupons.index') }}">{{ __('Coupons') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Coupon') }}</h5>
            <a href="{{ route('coupon.coupons.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('coupon.coupons.update', $item->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Code') }} <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                            placeholder="{{ __('Code Placeholder') }}" value="{{ old('code', $item->code) }}" required>
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Minimum Purchase') }}</label>
                        <input type="number" name="min_purchase" step="0.01" min="0" 
                            class="form-control @error('min_purchase') is-invalid @enderror"
                            placeholder="{{ __('Minimum Purchase Placeholder') }}" value="{{ old('min_purchase', $item->min_purchase) }}">
                        @error('min_purchase')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Discount Amount') }}</label>
                        <input type="number" name="discount_amount" step="0.01" min="0" 
                            class="form-control @error('discount_amount') is-invalid @enderror"
                            placeholder="{{ __('Discount Amount Placeholder') }}" value="{{ old('discount_amount', $item->discount_amount) }}"
                            id="discount_amount">
                        <small class="form-text text-muted">{{ __('Discount Amount Hint') }}</small>
                        @error('discount_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Discount Percent') }}</label>
                        <input type="number" name="discount_percent" min="0" max="100" 
                            class="form-control @error('discount_percent') is-invalid @enderror"
                            placeholder="{{ __('Discount Percent Placeholder') }}" value="{{ old('discount_percent', $item->discount_percent) }}"
                            id="discount_percent">
                        <small class="form-text text-muted">{{ __('Discount Percent Hint') }}</small>
                        @error('discount_percent')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Valid From') }}</label>
                        <input type="date" name="valid_from" 
                            class="form-control @error('valid_from') is-invalid @enderror"
                            value="{{ old('valid_from', $item->valid_from?->format('Y-m-d')) }}">
                        @error('valid_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Valid Until') }}</label>
                        <input type="date" name="valid_until" 
                            class="form-control @error('valid_until') is-invalid @enderror"
                            value="{{ old('valid_until', $item->valid_until?->format('Y-m-d')) }}">
                        @error('valid_until')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Usage Times') }}</label>
                        <input type="number" name="usage_times" min="0" 
                            class="form-control @error('usage_times') is-invalid @enderror"
                            placeholder="{{ __('Usage Times Placeholder') }}" value="{{ old('usage_times', $item->usage_times) }}">
                        <small class="form-text text-muted">{{ __('Usage Times Hint') }}</small>
                        @error('usage_times')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-check form-switch mt-4">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active"
                                value="1" id="is_active" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">{{ __('Is Active') }}</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle me-1"></i> {{ __('Update') }}
                        </button>
                        {{-- <a href="{{ route('coupon.coupons.index') }}" class="btn btn-secondary">{{ trans('coupon::coupons.cancel') }}</a> --}}
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Ensure only one discount type is filled
    document.getElementById('discount_amount').addEventListener('input', function() {
        if (this.value) {
            document.getElementById('discount_percent').value = '';
        }
    });
    
    document.getElementById('discount_percent').addEventListener('input', function() {
        if (this.value) {
            document.getElementById('discount_amount').value = '';
        }
    });
</script>
@endpush

