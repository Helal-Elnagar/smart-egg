@extends('dashboard::layouts.master')

@section('title', __('Push Notification'))

@section('breadcrumb')
    <li class="breadcrumb-item">@lang('Push Notification')</li>
    <li class="breadcrumb-item active">@lang('Create Notification')</li>
@endsection

@section('content')
<form method="POST" action="{{ route('dashboard.push.store') }}" class="needs-validation" novalidate>
    @csrf

    <div class="d-flex justify-content-end gap-2 mb-3">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-send"></i> @lang('Send Now')
        </button>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-3">
                <div class="card-header bg-white">
                    <strong>@lang('Notification Details')</strong>
                    <div class="text-muted small">@lang('Create a notification to send to your users')</div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title_en" class="form-label">@lang('Notification Title (EN)')</label>
                        <input type="text" id="title_en" name="title_en" class="form-control" maxlength="60" value="{{ old('title_en') }}" required>
                        <div class="form-text">@lang('Maximum 60 characters')</div>
                        @error('title_en')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="title_ar" class="form-label">@lang('Notification Title (AR)')</label>
                        <input type="text" id="title_ar" name="title_ar" class="form-control" maxlength="60" value="{{ old('title_ar') }}" required>
                        <div class="form-text">@lang('Maximum 60 characters')</div>
                        @error('title_ar')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="message_en" class="form-label">@lang('Notification Message (EN)')</label>
                        <textarea id="message_en" name="message_en" rows="4" class="form-control" maxlength="500" required>{{ old('message_en') }}</textarea>
                        <div class="form-text">@lang('Maximum 500 characters')</div>
                        @error('message_en')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="message_ar" class="form-label">@lang('Notification Message (AR)')</label>
                        <textarea id="message_ar" name="message_ar" rows="4" class="form-control" maxlength="500" required>{{ old('message_ar') }}</textarea>
                        <div class="form-text">@lang('Maximum 500 characters')</div>
                        @error('message_ar')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <strong>@lang('Recipients')</strong>
                    <div class="text-muted small">@lang('Select who will receive this notification')</div>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="audience" id="audStore" value="store" {{ old('audience', 'store')==='store'?'checked':'' }}>
                        <label class="form-check-label" for="audStore">@lang('Stores')</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="audience" id="audOrganization" value="organization" {{ old('audience')==='organization'?'checked':'' }}>
                        <label class="form-check-label" for="audOrganization">@lang('Organizations')</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="audience" id="audSupplier" value="supplier" {{ old('audience')==='supplier'?'checked':'' }}>
                        <label class="form-check-label" for="audSupplier">@lang('Suppliers')</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4"></div>
    </div>
</form>
@endsection

