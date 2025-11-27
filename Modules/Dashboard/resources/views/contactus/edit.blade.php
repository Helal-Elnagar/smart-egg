@extends('dashboard::layouts.master')

@section('title', __('Edit Category'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">{{ __('Categories') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('categories.edit_category_breadcrumb', ['id' => $item->id]) }}</h5>
            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.categories.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (Arabic)') }}</label>
                        <input type="text" name="name[ar]" class="form-control @error('name.ar') is-invalid @enderror"
                            placeholder="{{ __('Name (Arabic)') }}" value="{{ old('name.ar', $item->getTranslation('name', 'ar')) }}" required>
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (English)') }}</label>
                        <input type="text" name="name[en]" class="form-control @error('name.en') is-invalid @enderror"
                            placeholder="{{ __('Name (English)') }}" value="{{ old('name.en', $item->getTranslation('name', 'en')) }}" required>
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Parent Category') }}</label>
                        <select name="parent_id" class="form-select">
                            <option value="">{{ __('categories.main_category') }}</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id', $item->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active"
                                value="1" id="is_active"
                                {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">{{ __('categories.is_active') }}</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <x-dashboard::image-upload
                            name="image"
                            :label="__('Image')"
                            :placeholder="__('categories.click_to_change')"
                            :currentImage="$item->image_url"
                            :required="false"
                        />
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle me-1"></i> {{ __('categories.update') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
