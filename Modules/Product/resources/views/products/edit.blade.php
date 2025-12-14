@extends('dashboard::layouts.master')

@section('title', __('Edit Product'))

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Edit Product') }}</h5>
        <a href="{{ route('product.products.index') }}" class="btn btn-outline-secondary">{{
            __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <form action="{{ route('product.products.update', $item->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        placeholder="{{ __('Name') }}"
                        value="{{ old('name', $item->name) }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">{{ __('Description') }}</label>
                    <textarea name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="{{ __('Description') }}">{{ old('description', $item->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

           
                <div class="col-md-6">
                    <label class="form-label">{{ __('Packaging') }}</label>
                    <select name="packaging_ids[]" multiple class="form-select select2 @error('packaging_ids') is-invalid @enderror" data-placeholder="{{ __('Select Packaging') }}">
                        @php($selectedPackaging = $item->packaging->pluck('id')->all())
                        @foreach ($packaging as $p)
                        <option value="{{ $p->id }}" {{ in_array($p->id, old('packaging_ids', $selectedPackaging)) ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('packaging_ids')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Unit') }}</label>
                    <select name="unit_ids[]" multiple class="form-select select2 @error('unit_ids') is-invalid @enderror" data-placeholder="{{ __('Select Unit') }}">
                        @php($selectedUnits = $item->units->pluck('id')->all())
                        @foreach ($units as $u)
                        <option value="{{ $u->id }}" {{ in_array($u->id, old('unit_ids', $selectedUnits)) ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('unit_ids')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Product Type') }}</label>
                    <select name="product_type" class="form-select @error('product_type') is-invalid @enderror">
                        <option value="">{{ __('Select Type') }}</option>
                        @foreach ($types as $t)
                        <option value="{{ $t }}" {{ old('product_type', $item->product_type)==$t ? 'selected' : '' }}>
                            {{ __($t) }}
                        </option>
                        @endforeach
                    </select>
                    @error('product_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
          


                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" {{
                            old('is_active', $item->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">{{ __('Is Active')
                            }}</label>
                    </div>
                </div>

            
                <div class="col-12">
                    <x-dashboard::image-upload name="image" :label="__('Image')"
                        :placeholder="__('Click to Upload')" :currentImage="$item->image_url" />
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check-circle me-1"></i> {{ __('Update') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
