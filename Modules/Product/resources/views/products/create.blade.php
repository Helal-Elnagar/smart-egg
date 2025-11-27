@extends('dashboard::layouts.master')

@section('title', __('Add Product'))

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a>
</li>
<li class="breadcrumb-item active">{{ __('Add') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Add Product') }}</h5>
        <a href="{{ route('product.products.index') }}" class="btn btn-outline-secondary">{{
            __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <form action="{{ route('product.products.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name (Arabic)') }}</label>
                    <input type="text" name="name[ar]" class="form-control @error('name.ar') is-invalid @enderror"
                        placeholder="{{ __('Name (Arabic)') }}" value="{{ old('name.ar') }}" required>
                    @error('name.ar')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Name (English)') }}</label>
                    <input type="text" name="name[en]" class="form-control @error('name.en') is-invalid @enderror"
                        placeholder="{{ __('Name (English)') }}" value="{{ old('name.en') }}" required>
                    @error('name.en')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Description (Arabic)') }}</label>

                    <textarea name="description[ar]" required
                        class="form-control @error('description.ar') is-invalid @enderror"
                        placeholder="{{ __('Description (Arabic)') }}">{{ old('description.ar') }}</textarea>

                    @error('description.ar')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Description (English)') }}</label>

                    <textarea name="description[en]" required
                        class="form-control @error('description.en') is-invalid @enderror"
                        placeholder="{{ __('Description (English)') }}">{{ old('description.en') }}</textarea>

                    @error('description.en')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Parent Category') }}</label>
                    <select name="parent_category_id"
                        class="form-select @error('parent_category_id') is-invalid @enderror">
                        <option value="">{{ __('Select Parent Category') }}</option>
                        @foreach ($categories as $parentCategory)
                        <option value="{{ $parentCategory->id }}" {{ old('parent_category_id')==$parentCategory->id ?
                            'selected' : '' }}>
                            {{ $parentCategory->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('parent_category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Category') }}</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">{{ __('Select Category') }}</option>
                        @foreach ($categories as $parentCategory)
                        <optgroup label="{{ $parentCategory->name }}">
                            @foreach ($parentCategory->children as $childCategory)
                            <option value="{{ $childCategory->id }}" {{ old('category_id')==$childCategory->id ?
                                'selected' : '' }}>
                                {{ $childCategory->name }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                    @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Base Price') }}</label>
                    <input type="number" name="base_price" step="0.01" min="0"
                        class="form-control @error('base_price') is-invalid @enderror"
                        placeholder="{{ __('Base Price') }}" value="{{ old('base_price') }}"
                        required>
                    @error('base_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Discount Percentage') }}</label>
                    <input type="number" name="discount_percentage" step="0.01" min="0" max="100"
                        class="form-control @error('discount_percentage') is-invalid @enderror"
                        placeholder="{{ __('Discount Percentage') }}"
                        value="{{ old('discount_percentage') }}">
                    @error('discount_percentage')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Quantity') }}</label>
                    <input type="number" name="quantity" step="1" min="0"
                        class="form-control @error('quantity') is-invalid @enderror"
                        placeholder="{{ __('Quantity') }}" value="{{ old('quantity') }}" required>
                    @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                            checked>
                        <label class="form-check-label" for="is_active">{{ __('Status') }}</label>
                    </div>
                </div>

                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="is_refunded" value="1" id="is_refunded" {{
                        old('is_refunded') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_refunded">{{ __('Is Refunded')
                        }}</label>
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