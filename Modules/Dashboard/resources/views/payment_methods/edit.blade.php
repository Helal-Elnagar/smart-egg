@extends('dashboard::layouts.master')

@section('title', __('Edit Payment Method'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.payment_methods.index') }}">{{ __('Payment Methods') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Payment Method') }}</h5>
            <a href="{{ route('dashboard.payment_methods.index') }}"
                class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>{{ __('Note') }}:</strong> {{ __('You can only change the image and status. Name cannot be edited.') }}
            </div>

            <form class="needs-validation" novalidate method="POST" action="{{ route('dashboard.payment_methods.update', $item->id) }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                
                <div class="row g-3">
                    <!-- Name (Read-only) -->
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name') }}</label>
                        <input type="text" class="form-control" value="{{ $item->name }}" readonly>
                        <small class="form-text text-muted">{{ __('This field cannot be edited') }}</small>
                    </div>

                    <!-- Status (Editable) -->
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Status') }}</label>
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                @if($item->is_active)
                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                @else
                                    <span class="badge bg-danger">{{ __('Inactive') }}</span>
                                @endif
                            </label>
                        </div>
                        <small class="form-text text-muted">{{ __('You can enable or disable the payment method') }}</small>
                    </div>

                    <!-- Image (Editable) -->
                    <div class="col-12">
                        <x-dashboard::image-upload 
                            name="image" 
                            :label="__('Image')"
                            :placeholder="__('Click to Upload')"
                            :currentImage="$item->image_url"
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
