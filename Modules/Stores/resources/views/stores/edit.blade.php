@extends('dashboard::layouts.master')

@section('title', __('Edit Store'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.stores.index') }}">{{ __('Stores') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Edit') }} #{{ $store->id }}</h5>
        <a href="{{ route('dashboard.stores.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
    </div>
    <div class="card-body">
        <form id="store_form" data-validate="true" novalidate action="{{ route('dashboard.stores.update', $store->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Full Name') }}</label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $store->full_name) }}" required data-rules="minLength:2|maxLength:255">
                    <div class="invalid-feedback">@error('full_name'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $store->email) }}" required data-rules="email|maxLength:255">
                    <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Mobile Number') }}</label>
                    <input type="text" name="mobile_number" class="form-control @error('mobile_number') is-invalid @enderror" value="{{ old('mobile_number', $store->mobile_number) }}" required data-rules="pattern:^0?5[0-9]{8}$|maxLength:30">
                    <div class="invalid-feedback">@error('mobile_number'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Password') }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" placeholder="اتركه فارغًا للإبقاء على الحالي" data-rules="minLength:8">
                    <div class="invalid-feedback">@error('password'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Account Type') }}</label>
                    <select name="account_type" class="form-select @error('account_type') is-invalid @enderror" required>
                        <option value="">{{ __('Select') }}</option>
                        @foreach($accountTypes as $t)
                            @php $typeMap = ['grocery'=>__('Grocery'),'poultry_shop'=>__('Poultry Shop'),'supermarket'=>__('Supermarket')]; @endphp
                            <option value="{{ $t }}" {{ old('account_type', $store->account_type) == $t ? 'selected' : '' }}>{{ $typeMap[$t] ?? $t }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('account_type'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Commercial Registration Number') }}</label>
                    <input type="text" name="commercial_registration_number" class="form-control @error('commercial_registration_number') is-invalid @enderror" value="{{ old('commercial_registration_number', $store->commercial_registration_number) }}" required data-rules="maxLength:255">
                    <div class="invalid-feedback">@error('commercial_registration_number'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-3">
                    <label class="form-label">{{ __('Commercial Issue Date') }}</label>
                    <input type="date" name="registration_issue_date" class="form-control @error('registration_issue_date') is-invalid @enderror" value="{{ old('registration_issue_date', optional($store->registration_issue_date)->format('Y-m-d')) }}" required>
                    <div class="invalid-feedback">@error('registration_issue_date'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Commercial Expiry Date') }}</label>
                    <input type="date" name="registration_expiry_date" class="form-control @error('registration_expiry_date') is-invalid @enderror" value="{{ old('registration_expiry_date', optional($store->registration_expiry_date)->format('Y-m-d')) }}" required>
                    <div class="invalid-feedback">@error('registration_expiry_date'){{ $message }}@enderror</div>
                </div>

                <div class="col-12">
                    <x-dashboard::image-upload
                        name="commercial_registration_image"
                        :label="__('Commercial Registration Image')"
                        :placeholder="__('Click to Upload')"
                        :required="false"
                        accept="image/*,.pdf"
                        data-max-size="10"
                    />
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Tax Number') }}</label>
                    <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror" value="{{ old('tax_number', $store->tax_number) }}" required data-rules="maxLength:255">
                    <div class="invalid-feedback">@error('tax_number'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Region') }}</label>
                    <select name="region_id" class="form-select @error('region_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select') }}</option>
                        @foreach($regions as $r)
                            <option value="{{ $r->id }}" {{ old('region_id', $store->region_id) == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('region_id'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('City') }}</label>
                    <select name="city_id" class="form-select @error('city_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select') }}</option>
                        @foreach($cities as $c)
                            <option value="{{ $c->id }}" {{ old('city_id', $store->city_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('city_id'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Active') }}</label>
                    <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" {{ old('is_active', $store->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="0" {{ old('is_active', $store->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                    <div class="invalid-feedback">@error('is_active'){{ $message }}@enderror</div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> {{ __('Save') }}
                </button>
                <a href="{{ route('dashboard.stores.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
