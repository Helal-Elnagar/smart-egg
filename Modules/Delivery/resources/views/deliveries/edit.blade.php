@extends('dashboard::layouts.master')

@section('title', __('Edit Delivery'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('delivery.deliveries.index') }}">{{ __('Delivery') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Edit Delivery') }} #{{ $delivery->id }}</h5>
        <a href="{{ route('delivery.deliveries.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <form action="{{ route('delivery.deliveries.update', $delivery->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $delivery->name) }}" placeholder="{{ __('Name Placeholder') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Phone') }}</label>
                    <input type="tel" name="phone" class="form-control tel-input @error('phone') is-invalid @enderror" value="{{ old('phone', $delivery->phone) }}" placeholder="{{ __('Phone Placeholder') }}" required data-country-code="{{ ltrim(old('country_code', $delivery->country_code ?? '+966'), '+') }}">
                    <input type="hidden" name="country_code" value="{{ old('country_code', $delivery->country_code ?? '+966') }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $delivery->email) }}" placeholder="{{ __('Email Placeholder') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">{{ __('Status') }}</label>
                    <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" {{ old('is_active', $delivery->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="0" {{ old('is_active', $delivery->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Password') }} ({{ __('Optional') }})</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('Password Placeholder') }}">
                    <small class="text-muted">{{ __('Leave empty to keep current password') }}</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                <a href="{{ route('delivery.deliveries.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
