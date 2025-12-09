@extends('dashboard::layouts.master')

@section('title', __('Add Supplier'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.suppliers.index') }}">{{ __('Suppliers') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Add Supplier') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Add Supplier') }}</h5>
        <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
    </div>
    <div class="card-body">
        
        <form id="supplier_form" data-validate="true" novalidate action="{{ route('dashboard.suppliers.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">{{ __('Name') }}</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="{{ __('مثال: مؤسسة اليمامة') }}" required data-rules="required|minLength:2|maxLength:255">
            <div class="invalid-feedback">@error('name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="{{ __('مثال: name@example.com') }}" required data-rules="required|email|maxLength:255">
            <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Phone') }}</label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="{{ __('مثال: 05XXXXXXXX') }}" required data-rules="required|saudiMobile">
            <div class="invalid-feedback">@error('phone'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Password') }}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" placeholder="{{ __('8 أحرف على الأقل') }}" required data-rules="required|minLength:8">
            <div class="invalid-feedback">@error('password'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Account Type') }}</label>
            <select name="account_type" class="form-select @error('account_type') is-invalid @enderror" required data-rules="required|inList:farm,factory,supplier">
                <option value="">{{ __('Select') }}</option>
                @foreach($accountTypes as $t)
                    <option value="{{ $t }}" {{ old('account_type') == $t ? 'selected' : '' }}>{{ __($t) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback">@error('account_type'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Product Types') }}</label>
            <select name="product_types[]" class="form-select select2 @error('product_types') is-invalid @enderror" multiple data-rules="inList:poultry_meat,eggs,organic">
                @foreach($productTypes as $p)
                    <option value="{{ $p }}" {{ collect(old('product_types', []))->contains($p) ? 'selected' : '' }}>{{ __($p) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="product_types[]">@error('product_types'){{ $message }}@enderror</div>
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="logo"
                :label="__('Logo')"
                :placeholder="__('Click to Upload')"
                :required="false"
                accept="image/*"
                data-max-size="4"
            />
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Registration Number') }}</label>
            <input type="text" name="commercial_registration_number" class="form-control @error('commercial_registration_number') is-invalid @enderror" value="{{ old('commercial_registration_number') }}" placeholder="{{ __('10 أرقام (مثال: 1234567890)') }}" data-rules="saudiCR">
            <div class="invalid-feedback">@error('commercial_registration_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Issue Date') }}</label>
            <input type="date" name="commercial_issue_date" class="form-control @error('commercial_issue_date') is-invalid @enderror" value="{{ old('commercial_issue_date') }}">
            <div class="invalid-feedback">@error('commercial_issue_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Expiry Date') }}</label>
            <input type="date" name="commercial_expiry_date" class="form-control @error('commercial_expiry_date') is-invalid @enderror" value="{{ old('commercial_expiry_date') }}" placeholder="{{ __('بعد تاريخ الإصدار') }}" data-rules="afterField:commercial_issue_date">
            <div class="invalid-feedback">@error('commercial_expiry_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-12">
            <x-dashboard::image-upload
                name="commercial_document"
                :label="__('Commercial Document')"
                :placeholder="__('Click to Upload')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="tax_certificate_image"
                :label="__('Tax Certificate Image')"
                :placeholder="__('Click to Upload')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Tax Number') }}</label>
            <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror" maxlength="255" value="{{ old('tax_number') }}" placeholder="{{ __('15 رقماً ويبدأ بـ 3 (مثال: 3XXXXXXXXXXXXXX)') }}" data-rules="saudiVAT">
            <div class="invalid-feedback">@error('tax_number'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality License Number') }}</label>
            <input type="text" name="municipality_license_number" class="form-control @error('municipality_license_number') is-invalid @enderror" maxlength="255" value="{{ old('municipality_license_number') }}" placeholder="{{ __('بين 8 و 12 رقماً') }}" data-rules="baladiyaLicense">
            <div class="invalid-feedback">@error('municipality_license_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality Issue Date') }}</label>
            <input type="date" name="municipality_issue_date" id="municipality_issue_date" class="form-control @error('municipality_issue_date') is-invalid @enderror" value="{{ old('municipality_issue_date') }}">
            <div class="invalid-feedback">@error('municipality_issue_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality Expiry Date') }}</label>
            <input type="date" name="municipality_expiry_date" id="municipality_expiry_date" class="form-control @error('municipality_expiry_date') is-invalid @enderror" value="{{ old('municipality_expiry_date') }}" placeholder="{{ __('بعد تاريخ الإصدار') }}" data-rules="afterField:municipality_issue_date">
            <div class="invalid-feedback">@error('municipality_expiry_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-12">
            <x-dashboard::image-upload
                name="municipality_license_image"
                :label="__('Municipality License Image')"
                :placeholder="__('Click to Upload')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="phone_ownership_image"
                :label="__('Phone Ownership Image')"
                :placeholder="__('Click to Upload')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('City') }}</label>
            <select name="city_id" id="supplier-city" class="form-select select2 @error('city_id') is-invalid @enderror">
                <option value="">{{ __('Select') }}</option>
                @foreach($cities as $c)
                    <option value="{{ $c->id }}">{{ $c->getTranslation('name', app()->getLocale()) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="city_id">@error('city_id'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Region') }}</label>
            <select name="region_id" id="supplier-region" class="form-select select2 @error('region_id') is-invalid @enderror">
                <option value="">{{ __('Select') }}</option>
            </select>
            <div class="invalid-feedback" data-error-for="region_id">@error('region_id'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Bank Name') }}</label>
            <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" maxlength="255" value="{{ old('bank_name') }}" placeholder="{{ __('حتى 255 حرفاً') }}" data-rules="maxLength:255">
            <div class="invalid-feedback">@error('bank_name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Beneficiary Name') }}</label>
            <input type="text" name="beneficiary_name" class="form-control @error('beneficiary_name') is-invalid @enderror" maxlength="255" value="{{ old('beneficiary_name') }}" placeholder="{{ __('حتى 255 حرفاً') }}" data-rules="maxLength:255">
            <div class="invalid-feedback">@error('beneficiary_name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Account Number') }}</label>
            <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" maxlength="255" value="{{ old('account_number') }}" placeholder="{{ __('بين 8 و 20 رقماً') }}" data-rules="accountNumber">
            <div class="invalid-feedback">@error('account_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('IBAN') }}</label>
            <input type="text" name="iban" class="form-control @error('iban') is-invalid @enderror" maxlength="255" value="{{ old('iban') }}" placeholder="{{ __('SA + 22 رقم (مثال: SA123...)') }}" data-rules="saudiIBAN">
            <div class="invalid-feedback">@error('iban'){{ $message }}@enderror</div>
        </div>

        <div class="col-12">
            <x-dashboard::map-picker name="map_location" :label="__('Map Location')" />
        </div>
        
<button class="btn btn-primary" type="submit">
                            <i class="bi bi-check-circle me-1"></i> {{ __('Save') }}
                        </button>           
    </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(function(){
    function setRegionByCity(cityId){
        if(!cityId){
            $('#supplier-region').empty().append('<option value="">{{ __('Select') }}</option>').trigger('change');
            return;
        }
        $.get('{{ route('dashboard.cities.regionByCity') }}', { city_id: cityId }).done(function(res){
            $('#supplier-region').empty();
            if(res && res.region){
                $('#supplier-region').append($('<option>', { value: res.region.id, text: res.region.name }));
                $('#supplier-region').val(res.region.id).trigger('change');
            } else {
                $('#supplier-region').append('<option value="">{{ __('Select') }}</option>').trigger('change');
            }
        });
    }
    $('#supplier-city').on('change', function(){
        setRegionByCity($(this).val());
    });

});
</script>

@endpush
