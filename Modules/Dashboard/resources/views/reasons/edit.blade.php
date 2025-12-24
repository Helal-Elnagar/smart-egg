@extends('dashboard::layouts.master')

@section('title', __('Edit Reason'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.reasons.index') }}">{{ __('Reasons') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Reason') }}</h5>
            <a href="{{ route('dashboard.reasons.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.reasons.update', $item->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (Arabic)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name[ar]" class="form-control @error('name.ar') is-invalid @enderror"
                            placeholder="{{ __('Name (Arabic)') }}" value="{{ old('name.ar', $item->getTranslation('name', 'ar')) }}" required>
                        @error('name.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (English)') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name[en]" class="form-control @error('name.en') is-invalid @enderror"
                            placeholder="{{ __('Name (English)') }}" value="{{ old('name.en', $item->getTranslation('name', 'en')) }}" required>
                        @error('name.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Reason Type') }} <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">{{ __('Select Type') }}</option>
                            @foreach($types as $type)
                                <option value="{{ $type->value }}" {{ old('type', $item->type->value) == $type->value ? 'selected' : '' }}>
                                    {{ $type->label() }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
