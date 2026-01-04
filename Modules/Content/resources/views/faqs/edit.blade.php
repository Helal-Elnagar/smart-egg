@extends('dashboard::layouts.master')

@section('title', __('تعديل الاساله الشائعه'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.faqs.index') }}">{{ __('FAQs') }}</a></li>
    <li class="breadcrumb-item active">{{ __('تعديل الاساله الشائعه') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('تعديل الاساله الشائعه') }}</h5>
            <a href="{{ route('dashboard.faqs.index') }}"
                class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.faqs.update', $item->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Question (Arabic)') }}</label>
                        <input type="text" name="question[ar]" class="form-control @error('question.ar') is-invalid @enderror"
                            placeholder="{{ __('Question (Arabic)') }}"
                            value="{{ old('question.ar', $item->getTranslation('question', 'ar')) }}" required>
                        @error('question.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Question (English)') }}</label>
                        <input type="text" name="question[en]" class="form-control @error('question.en') is-invalid @enderror"
                            placeholder="{{ __('Question (English)') }}"
                            value="{{ old('question.en', $item->getTranslation('question', 'en')) }}">
                        @error('question.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">{{ __('Answer (Arabic)') }}</label>
                        <textarea id="answer_ar" name="answer[ar]" required class="form-control @error('answer.ar') is-invalid @enderror"
                            placeholder="{{ __('Answer (Arabic)') }}">{{ old('answer.ar', $item->getTranslation('answer', 'ar')) }}</textarea>
                        @error('answer.ar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Answer (English)') }}</label>
                        <textarea id="answer_en" name="answer[en]" class="form-control @error('answer.en') is-invalid @enderror"
                            placeholder="{{ __('Answer (English)') }}">{{ old('answer.en', $item->getTranslation('answer', 'en')) }}</textarea>
                        @error('answer.en')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">{{ __('Order') }}</label>
                        <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                            placeholder="0" value="{{ old('sort_order', $item->sort_order) }}">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-check form-switch mt-4">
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
        function initCkEditorsFaqEdit(){
            if (window.CKEDITOR && CKEDITOR.replace) {
                CKEDITOR.replace('answer_ar');
                CKEDITOR.replace('answer_en');
            }
        }
    </script>
    <script src="https://cdn.ckeditor.com/4.25.1/standard/ckeditor.js" onload="initCkEditorsFaqEdit()" onerror="(function(){var s=document.createElement('script');s.src='{{ asset('dashboard-assets/js/ckeditor/ckeditor.js') }}';s.onload=initCkEditorsFaqEdit;document.head.appendChild(s);})()"></script>
@endpush
