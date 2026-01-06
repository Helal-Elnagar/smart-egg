@extends('dashboard::layouts.master')

@section('title', __('Edit Company'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.companies.index') }}">{{ __('Companies') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ __('Edit Company') }} #{{ $company->id }}</h5>
            <a href="{{ route('dashboard.companies.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $company->name) }}" placeholder="{{ __('Name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Type') }}</label>
                        <select name="type" class="form-select" required>
                            <option value="">{{ __('Select') }}</option>
                            @foreach($types as $t)
                                <option value="{{ $t }}" {{ old('type', $company->type) === $t ? 'selected' : '' }}>{{ __('company.types.' . $t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Fees') }}</label>
                        <input type="number" step="0.01" min="0" name="fees" class="form-control" value="{{ old('fees', $company->fees) }}" placeholder="{{ __('Fees') }}">
                    </div>


                     <div class="col-12">
                        <x-dashboard::image-upload
                            name="company_logo"
                            :label="__('company_logo')"
                            :placeholder="__('company_logo.click_to_change')"
                            :currentImage="$item->image_url"
                            :required="false"
                        />
                    </div>

                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                    <a href="{{ route('dashboard.companies.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
