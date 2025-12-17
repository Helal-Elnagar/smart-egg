@extends('dashboard::layouts.master')

@section('title', __('Add Product'))

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('product.products.index', ['product_type' => $selectedType ?? 'egg']) }}">{{ __('Products') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Add') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Add Product') }}</h5>
        <a href="{{ route('product.products.index', ['product_type' => $selectedType ?? 'egg']) }}" class="btn btn-outline-secondary">{{
            __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <form action="{{ route('product.products.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        placeholder="{{ __('Name') }}" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Product Type') }}</label>
                    <select name="product_type" class="form-select @error('product_type') is-invalid @enderror" required 
                        {{ $selectedType ? 'readonly style=pointer-events:none;background-color:#e9ecef;' : '' }}>
                        <option value="">{{ __('Select Type') }}</option>
                        @foreach ($types as $t)
                        <option value="{{ $t }}" {{ (old('product_type') == $t || $selectedType == $t) ? 'selected' : '' }}>
                            {{ __($t) }}
                        </option>
                        @endforeach
                    </select>
                    <!-- If readonly, the value isn't submitted by standard forms usually unless we ensure it's selected. 
                         However, readonly selects ARE submitted in HTML5 if user didn't change them. 
                         But 'disabled' selects are not. 'readonly' doesn't technically exist for select, only input.
                         So we need a hidden input if we disable it.
                         But pointer-events:none + style is a hack.
                         Better: use a hidden input if $selectedType exists.
                    -->
                    @if($selectedType)
                        <input type="hidden" name="product_type" value="{{ $selectedType }}">
                    @endif
                    @error('product_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">{{ __('Description') }}</label>
                    <textarea name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="{{ __('Description') }}">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                            checked>
                        <label class="form-check-label" for="is_active">{{ __('Status') }}</label>
                    </div>
                </div>

                <div class="col-12">
                    <x-dashboard::image-upload name="image" :label="__('Image')"
                        :placeholder="__('Click to Upload')" />
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check-circle me-1"></i> {{ __('Save') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
