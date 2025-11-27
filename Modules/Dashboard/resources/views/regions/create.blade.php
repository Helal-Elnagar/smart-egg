@extends('dashboard::layouts.master')

@section('title', __('Add Region'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.regions.index') }}">{{ __('Regions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Add New') }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ __('Add Region') }}</h5>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.regions.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Region Name') }}</label>
                        <textarea name="name" class="form-control" placeholder="{{ __('Region Name') }}" rows="3">{{ old('name') }}</textarea>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                 <div class="col-md-12 mt-3">
        <label class="form-label">{{ __('Country') }}</label>
        <select name="country_id" class="form-control">
<option value="">{{ __('Select Country') }}</option>
            @foreach($countries as $country)
                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
        @error('country_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
               <div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">
        <i class="bi bi-save me-2"></i>
        {{ __('Save') }}
    </button>
    <a href="{{ route('dashboard.regions.index') }}" class="btn btn-secondary">
        <i class="bi bi-x-circle me-2"></i>
        {{ __('Cancel') }}
    </a>
</div>

            </form>
        </div>
    </div>
@endsection
