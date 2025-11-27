@extends('dashboard::layouts.master')

@section('title', __('Edit Client Review'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.client-reviews.index') }}">{{ __('Client Reviews') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Client Review') }} #{{ $clientReview->id }}</h5>
            <a href="{{ route('dashboard.client-reviews.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form id="review_form" class="needs-validation" novalidate action="{{ route('dashboard.client-reviews.update', $clientReview->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $clientReview->id }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name') }} <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="{{ __('Name') }}"
                            value="{{ old('name', $clientReview->name) }}"
                            maxlength="255"
                            required
                        >
                        <div id="name_error" class="invalid-feedback">
                            @error('name'){{ $message }}@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('Sort Order') }}</label>
                        <input
                            type="number"
                            name="sort_order"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            placeholder="{{ __('Sort Order') }}"
                            value="{{ old('sort_order', $clientReview->sort_order) }}"
                            min="0"
                        >
                        <div id="sort_order_error" class="invalid-feedback">
                            @error('sort_order'){{ $message }}@enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">{{ __('Review') }} <span class="text-danger">*</span></label>
                        <textarea
                            name="body"
                            rows="4"
                            class="form-control @error('body') is-invalid @enderror"
                            placeholder="{{ __('Review') }}"
                            maxlength="1000"
                            required
                        >{{ old('body', $clientReview->body) }}</textarea>
                        <div id="body_error" class="invalid-feedback">
                            @error('body'){{ $message }}@enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <x-dashboard::image-upload
                            name="image"
                            :label="__('Image')"
                            :placeholder="__('Click to Change')"
                            :currentImage="$clientReview->image ? asset('storage/'.$clientReview->image) : null"
                            :required="false"
                        />
                        <small class="text-muted">{{ __('Recommended size: 200x200px') }}</small>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', $clientReview->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                {{ __('Is Active') }}
                            </label>
                        </div>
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
