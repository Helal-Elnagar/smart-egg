@extends('dashboard::layouts.master')

@section('title', __('تعديل خبر'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.blogs.index') }}">{{ __('Blogs') }}</a></li>
    <li class="breadcrumb-item active">{{ __('تعديل خبر') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('تعديل خبر') }} #{{ $blog->id }}</h5>
            <a href="{{ route('dashboard.blogs.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Title') }}</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $blog->title) }}" placeholder="{{ __('Title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Image') }}</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($blog->hasMedia('blogs'))
                            <div class="mt-2">
                                <img src="{{ $blog->getFirstMediaUrl('blogs', 'thumb') }}" alt="{{ $blog->title }}" class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        @endif
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Description') }}</label>
                        <textarea id="blog_description" name="description" class="form-control @error('description') is-invalid @enderror" rows="6" placeholder="{{ __('Description') }}">{{ old('description', $blog->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $blog->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">{{ __('Active') }}</label>
                        </div>
                    </div> --}}
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('dashboard.blogs.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function initCkEditorsBlogEdit(){
            if (window.CKEDITOR && CKEDITOR.replace) {
                CKEDITOR.replace('blog_description');
            }
        }
    </script>
    <script src="https://cdn.ckeditor.com/4.25.1/standard/ckeditor.js" onload="initCkEditorsBlogEdit()" onerror="(function(){var s=document.createElement('script');s.src='{{ asset('dashboard-assets/js/ckeditor/ckeditor.js') }}';s.onload=initCkEditorsBlogEdit;document.head.appendChild(s);})()"></script>
@endpush
