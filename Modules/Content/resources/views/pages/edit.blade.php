@extends('dashboard::layouts.master')

@section('title', __('Edit Page'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.pages.index') }}">{{ __('Pages') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Page') }}</h5>
            <a href="{{ route('dashboard.pages.index') }}"
                class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.pages.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Title (Arabic)') }}</label>
                        <input type="text" name="title[ar]" class="form-control @error('title.ar') is-invalid @enderror"
                            placeholder="{{ __('Title (Arabic)') }}"
                            value="{{ old('title.ar', $item->getTranslation('title', 'ar')) }}" required>
                        @error('title.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Title (English)') }}</label>
                        <input type="text" name="title[en]" class="form-control @error('title.en') is-invalid @enderror"
                            placeholder="{{ __('Title (English)') }}"
                            value="{{ old('title.en', $item->getTranslation('title', 'en')) }}">
                        @error('title.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">{{ __('Content (Arabic)') }}</label>
                        <textarea id="content_ar" name="content[ar]" required class="form-control @error('content.ar') is-invalid @enderror"
                            placeholder="{{ __('Content (Arabic)') }}">{{ old('content.ar', $item->getTranslation('content', 'ar')) }}</textarea>
                        @error('content.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Content (English)') }}</label>
                        <textarea id="content_en" name="content[en]" class="form-control @error('content.en') is-invalid @enderror"
                            placeholder="{{ __('Content (English)') }}">{{ old('content.en', $item->getTranslation('content', 'en')) }}</textarea>
                        @error('content.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                                {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">{{ __('Status') }}</label>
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

@push('scripts')
    <script>
        function initCkEditorsPagesEdit(){
            if (window.CKEDITOR && CKEDITOR.replace) {
                CKEDITOR.replace('content_ar');
                CKEDITOR.replace('content_en');
            }
        }
    </script>
    <script src="https://cdn.ckeditor.com/4.25.1/standard/ckeditor.js" onload="initCkEditorsPagesEdit()" onerror="(function(){var s=document.createElement('script');s.src='{{ asset('dashboard-assets/js/ckeditor/ckeditor.js') }}';s.onload=initCkEditorsPagesEdit;document.head.appendChild(s);})()"></script>
@endpush
