@extends('dashboard::layouts.master')

@section('title', __('Edit Organization'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.organizations.index') }}">{{ __('Organizations') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Edit') }} #{{ $organization->id }}</h5>
        <a href="{{ route('dashboard.organizations.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
    </div>
    <div class="card-body">
        <form id="organization_form" data-validate="true" novalidate action="{{ route('dashboard.organizations.update', $organization->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Full Name') }}</label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $organization->full_name) }}" required data-rules="minLength:2|maxLength:255">
                    <div class="invalid-feedback">@error('full_name'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $organization->email) }}" required data-rules="email|maxLength:255">
                    <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Mobile Number') }}</label>
                    <input type="text" name="mobile_number" class="form-control @error('mobile_number') is-invalid @enderror" value="{{ old('mobile_number', $organization->mobile_number) }}" required data-rules="pattern:^0?5[0-9]{8}$|maxLength:30">
                    <div class="invalid-feedback">@error('mobile_number'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Password') }}</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" placeholder="اتركه فارغًا للإبقاء على الحالي" data-rules="minLength:8">
                    <div class="invalid-feedback">@error('password'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Account Type') }}</label>
                    <select name="account_type" class="form-select @error('account_type') is-invalid @enderror" required>
                        <option value="">{{ __('Select') }}</option>
                        @foreach($accountTypes as $t)
                            @php $typeMap = ['government'=>__('Government'),'institution'=>__('Institution'),'factory'=>__('Factory'),'company'=>__('Company'),'hospital'=>__('Hospital')]; @endphp
                            <option value="{{ $t }}" {{ old('account_type', $organization->account_type) == $t ? 'selected' : '' }}>{{ $typeMap[$t] ?? $t }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('account_type'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Establishment Name') }}</label>
                    <input type="text" name="establishment_name" class="form-control @error('establishment_name') is-invalid @enderror" value="{{ old('establishment_name', $organization->establishment_name) }}" required data-rules="minLength:2|maxLength:255">
                    <div class="invalid-feedback">@error('establishment_name'){{ $message }}@enderror</div>
                </div>

                <div class="col-12">
                    <x-dashboard::image-upload
                        name="establishment_logo"
                        :label="__('Organization Logo')"
                        :placeholder="__('Click to Upload')"
                        :required="false"
                        accept="image/*,.pdf"
                        data-max-size="10"
                    />
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Commercial Registration Number') }}</label>
                    <input type="text" name="commercial_registration_number" class="form-control @error('commercial_registration_number') is-invalid @enderror" value="{{ old('commercial_registration_number', $organization->commercial_registration_number) }}" required data-rules="maxLength:255">
                    <div class="invalid-feedback">@error('commercial_registration_number'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Commercial Issue Date') }}</label>
                    <input type="date" name="registration_issue_date" class="form-control @error('registration_issue_date') is-invalid @enderror" value="{{ old('registration_issue_date', optional($organization->registration_issue_date)->format('Y-m-d')) }}" required>
                    <div class="invalid-feedback">@error('registration_issue_date'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('Commercial Expiry Date') }}</label>
                    <input type="date" name="registration_expiry_date" class="form-control @error('registration_expiry_date') is-invalid @enderror" value="{{ old('registration_expiry_date', optional($organization->registration_expiry_date)->format('Y-m-d')) }}" required>
                    <div class="invalid-feedback">@error('registration_expiry_date'){{ $message }}@enderror</div>
                </div>

                <div class="col-12">
                    <x-dashboard::image-upload
                        name="commercial_registration_image"
                        :label="__('Commercial Registration Image')"
                        :placeholder="__('Click to Upload')"
                        :required="false"
                        accept="image/*,.pdf"
                        data-max-size="10"
                    />
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Tax Number') }}</label>
                    <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror" value="{{ old('tax_number', $organization->tax_number) }}" required data-rules="maxLength:255">
                    <div class="invalid-feedback">@error('tax_number'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('Legal Agent Name') }}</label>
                    <input type="text" name="legal_agent_name" class="form-control @error('legal_agent_name') is-invalid @enderror" value="{{ old('legal_agent_name', $organization->legal_agent_name) }}" required data-rules="minLength:2|maxLength:255">
                    <div class="invalid-feedback">@error('legal_agent_name'){{ $message }}@enderror</div>
                </div>

                <div class="col-12">
                    <x-dashboard::image-upload
                        name="agency_document_image"
                        :label="__('Legal Agency Image')"
                        :placeholder="__('Click to Upload')"
                        :required="false"
                        accept="image/*,.pdf"
                        data-max-size="10"
                    />
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Region') }}</label>
                    <select name="region_id" id="organization-region" class="form-select @error('region_id') is-invalid @enderror" required>
                        @php
                            $initialRegionId = $organization->region_id ?? null;
                            $initialRegionName = optional($organization->region)->getTranslation('name', app()->getLocale());
                        @endphp
                        @if($initialRegionId && $initialRegionName)
                            <option value="{{ $initialRegionId }}" selected>{{ $initialRegionName }}</option>
                        @else
                            <option value="">{{ __('Select') }}</option>
                        @endif
                    </select>
                    <div class="invalid-feedback">@error('region_id'){{ $message }}@enderror</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('City') }}</label>
                    <select name="city_id" id="organization-city" class="form-select @error('city_id') is-invalid @enderror" required>
                        <option value="">{{ __('Select') }}</option>
                        @foreach($cities as $c)
                            <option value="{{ $c->id }}" {{ old('city_id', $organization->city_id) == $c->id ? 'selected' : '' }}>{{ method_exists($c, 'getTranslation') ? $c->getTranslation('name', app()->getLocale()) : $c->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">@error('city_id'){{ $message }}@enderror</div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Active') }}</label>
                    <select name="is_active" class="form-select @error('is_active') is-invalid @enderror">
                        <option value="1" {{ old('is_active', $organization->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="0" {{ old('is_active', $organization->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                    </select>
                    <div class="invalid-feedback">@error('is_active'){{ $message }}@enderror</div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> {{ __('Save') }}
                </button>
                <a href="{{ route('dashboard.organizations.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
$(function(){
    function setRegionByCity(cityId){
        const $region = $('#organization-region');
        if(!cityId){
            $region.empty().append('<option value="">{{ __('Select') }}</option>').trigger('change');
            return;
        }
        $.get('{{ route('dashboard.cities.regionByCity') }}', { city_id: cityId }).done(function(res){
            $region.empty();
            if(res && res.region){
                $region.append($('<option>', { value: res.region.id, text: res.region.name }));
                $region.val(res.region.id).trigger('change');
            } else {
                $region.append('<option value="">{{ __('Select') }}</option>').trigger('change');
            }
        });
    }

    $('#organization-city').on('change', function(){
        setRegionByCity($(this).val());
    });
});
</script>
@endpush
@endsection
