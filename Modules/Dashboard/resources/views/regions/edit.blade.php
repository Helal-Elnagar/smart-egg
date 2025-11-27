@extends('dashboard::layouts.master')

@section('title', __('Edit Region'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.regions.index') }}">{{ __('Regions') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ __('Edit Region') }}</h5>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.regions.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">{{ __('Region Name') }}</label>
                        <textarea name="name" class="form-control" placeholder="{{ __('Region Name') }}" rows="3">{{ old('name', $item->name) }}</textarea>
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
            <option value="{{ $country->id }}" 
                {{ (old('country_id', $item->country_id) == $country->id) ? 'selected' : '' }}>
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
        {{ __('Update') }}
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
