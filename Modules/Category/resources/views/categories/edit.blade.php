@extends('dashboard::layouts.master')

@section('title', __('Edit Category'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">{{ __('Categories') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Category', ['id' => $item->id]) }}</h5>
            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form id="category_form" class="needs-validation" novalidate action="{{ route('dashboard.categories.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (Arabic)') }}</label>
                        <input
                            type="text"
                            name="name[ar]"
                            class="form-control @error('name.ar') is-invalid @enderror"
                            placeholder="{{ __('Name (Arabic)') }}"
                            value="{{ old('name.ar', $item->getTranslation('name', 'ar')) }}"
                            maxlength="191"
                            required
                        >
                        <div id="name_ar_error" class="invalid-feedback">
                            @error('name.ar'){{ $message }}@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (English)') }}</label>
                        <input
                            type="text"
                            name="name[en]"
                            class="form-control @error('name.en') is-invalid @enderror"
                            placeholder="{{ __('Name (English)') }}"
                            value="{{ old('name.en', $item->getTranslation('name', 'en')) }}"
                            maxlength="191"
                            required
                        >
                        <div id="name_en_error" class="invalid-feedback">
                            @error('name.en'){{ $message }}@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Parent Category') }}</label>
                        <select name="parent_id" class="form-select">
                            <option value="">{{ __('Parent Category') }}</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id', $item->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}</option>
                            @endforeach
                        </select>
                        <div id="parent_id_error" class="invalid-feedback"></div>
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
                            <i class="bi bi-check-circle me-1"></i> {{ __('Update') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
