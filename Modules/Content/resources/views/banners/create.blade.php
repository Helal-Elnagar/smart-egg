@extends('dashboard::layouts.master')

@section('title', __('Add Banner'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.banners.index') }}">{{ __('Banners') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Add New') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Add Banner') }}</h5>
            <a href="{{ route('dashboard.banners.index') }}"
                class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.banners.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Link') }}</label>
                        <input type="text" name="link" class="form-control @error('link') is-invalid @enderror"
                            placeholder="{{ __('Link') }}" value="{{ old('link') }}">
                        @error('link')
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

                    <div class="col-12">
                        <x-dashboard::image-upload 
                            name="banner_ar" 
                            :label="__('Banner (Arabic)')"
                            :placeholder="__('Click to Upload')"
                        />
                    </div>

                    <div class="col-12">
                        <x-dashboard::image-upload 
                            name="banner_en" 
                            :label="__('Banner (English)')"
                            :placeholder="__('Click to Upload')"
                        />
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
