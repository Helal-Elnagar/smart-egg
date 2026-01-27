@extends('dashboard::layouts.master')

@section('title', __('Edit Supplier'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.suppliers.index') }}">{{ __('Suppliers') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit Supplier') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Edit Supplier') }}</h5>
        <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
    </div>
    <div class="card-body">
        <form id="supplier_form" class="needs-validation" novalidate action="{{ route('dashboard.suppliers.update', $supplier->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">{{ __('Name') }}</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $supplier->name) }}" required>
            <div class="invalid-feedback">@error('name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Email') }}</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $supplier->email) }}" required>
            <div class="invalid-feedback">@error('email'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Phone') }}</label>
            <input type="tel" name="phone" class="form-control tel-input @error('phone') is-invalid @enderror" value="{{ old('phone', $supplier->phone) }}" required>
            <div class="invalid-feedback">@error('phone'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Password') }}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" placeholder="********">
            <div class="invalid-feedback">@error('password'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Account Type') }}</label>
            <select name="account_type" class="form-select @error('account_type') is-invalid @enderror" required>
                @foreach($accountTypes as $t)
                    <option value="{{ $t }}" {{ old('account_type', $supplier->account_type) == $t ? 'selected' : '' }}>{{ __($t) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback">@error('account_type'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Product Types') }}</label>
            <select name="product_types[]" class="form-select select2 @error('product_types') is-invalid @enderror" multiple>
                @foreach($productTypes as $p)
                    <option value="{{ $p }}" {{ in_array($p, old('product_types', $supplier->product_types ?? [])) ? 'selected' : '' }}>{{ __($p) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="product_types[]">@error('product_types'){{ $message }}@enderror</div>
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="logo"
                :label="__('Logo')"
                :placeholder="__('categories.click_to_change')"
                :currentImage="$supplier->getFirstMediaUrl('supplier_logo')"
                :required="false"
                accept="image/*"
                data-max-size="4"
            />
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Registration Number') }}</label>
            <input type="text" name="commercial_registration_number" class="form-control @error('commercial_registration_number') is-invalid @enderror" value="{{ old('commercial_registration_number', $supplier->commercial_registration_number) }}">
            <div class="invalid-feedback">@error('commercial_registration_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Issue Date') }}</label>
            <input type="date" name="commercial_issue_date" class="form-control @error('commercial_issue_date') is-invalid @enderror" value="{{ old('commercial_issue_date', optional($supplier->commercial_issue_date)->format('Y-m-d')) }}">
            <div class="invalid-feedback">@error('commercial_issue_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Commercial Expiry Date') }}</label>
            <input type="date" name="commercial_expiry_date" class="form-control @error('commercial_expiry_date') is-invalid @enderror" value="{{ old('commercial_expiry_date', optional($supplier->commercial_expiry_date)->format('Y-m-d')) }}">
            <div class="invalid-feedback">@error('commercial_expiry_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-12">
            <x-dashboard::image-upload
                name="commercial_document"
                :label="__('Commercial Document')"
                :placeholder="__('categories.click_to_change')"
                :currentImage="$supplier->getFirstMediaUrl('supplier_commercial_document')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="tax_certificate_image"
                :label="__('Tax Certificate Image')"
                :placeholder="__('categories.click_to_change')"
                :currentImage="$supplier->getFirstMediaUrl('supplier_tax_certificate')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Tax Number') }}</label>
            <input type="text" name="tax_number" class="form-control @error('tax_number') is-invalid @enderror" maxlength="255" value="{{ old('tax_number', $supplier->tax_number) }}">
            <div class="invalid-feedback">@error('tax_number'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality License Number') }}</label>
            <input type="text" name="municipality_license_number" class="form-control @error('municipality_license_number') is-invalid @enderror" maxlength="255" value="{{ old('municipality_license_number', $supplier->municipality_license_number) }}">
            <div class="invalid-feedback">@error('municipality_license_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality Issue Date') }}</label>
            <input type="date" name="municipality_issue_date" id="municipality_issue_date" class="form-control @error('municipality_issue_date') is-invalid @enderror" value="{{ old('municipality_issue_date', optional($supplier->municipality_issue_date)->format('Y-m-d')) }}">
            <div class="invalid-feedback">@error('municipality_issue_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Municipality Expiry Date') }}</label>
            <input type="date" name="municipality_expiry_date" id="municipality_expiry_date" class="form-control @error('municipality_expiry_date') is-invalid @enderror" value="{{ old('municipality_expiry_date', optional($supplier->municipality_expiry_date)->format('Y-m-d')) }}">
            <div class="invalid-feedback">@error('municipality_expiry_date'){{ $message }}@enderror</div>
        </div>
        <div class="col-12">
            <x-dashboard::image-upload
                name="municipality_license_image"
                :label="__('Municipality License Image')"
                :placeholder="__('categories.click_to_change')"
                :currentImage="$supplier->getFirstMediaUrl('supplier_municipality_license')"
                :required="false"
                accept="image/*"
                data-max-size="8"
            />
        </div>

        <div class="col-12">
            <x-dashboard::image-upload
                name="phone_ownership_image"
                :label="__('Phone Ownership Image')"
                :placeholder="__('categories.click_to_change')"
                :currentImage="$supplier->getFirstMediaUrl('supplier_phone_ownership')"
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
                    <option value="{{ $c->id }}" {{ old('city_id', $supplier->city_id) == $c->id ? 'selected' : '' }}>{{ $c->getTranslation('name', app()->getLocale()) }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" data-error-for="city_id">@error('city_id'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Region') }}</label>
            <select name="region_id" id="supplier-region" class="form-select select2 @error('region_id') is-invalid @enderror">
                @if($currentRegion)
                    <option value="{{ $currentRegion->id }}" selected>{{ $currentRegion->getTranslation('name', app()->getLocale()) }}</option>
                @else
                    <option value="">{{ __('Select') }}</option>
                @endif
            </select>
            <div class="invalid-feedback" data-error-for="region_id">@error('region_id'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Bank Name') }}</label>
            <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" maxlength="255" value="{{ old('bank_name', $supplier->bank_name) }}">
            <div class="invalid-feedback">@error('bank_name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Beneficiary Name') }}</label>
            <input type="text" name="beneficiary_name" class="form-control @error('beneficiary_name') is-invalid @enderror" maxlength="255" value="{{ old('beneficiary_name', $supplier->beneficiary_name) }}">
            <div class="invalid-feedback">@error('beneficiary_name'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Account Number') }}</label>
            <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" maxlength="255" value="{{ old('account_number', $supplier->account_number) }}">
            <div class="invalid-feedback">@error('account_number'){{ $message }}@enderror</div>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('IBAN') }}</label>
            <input type="text" name="iban" class="form-control @error('iban') is-invalid @enderror" maxlength="255" value="{{ old('iban', $supplier->iban) }}">
            <div class="invalid-feedback">@error('iban'){{ $message }}@enderror</div>
        </div>

        <div class="col-md-4">
            <label class="form-label">{{ __('Review Status') }}</label>
            <select name="review_status" class="form-select" required>
              @foreach(['Pending','Approved','Rejected'] as $st)
    <option value="{{ $st }}" {{ old('review_status', $supplier->review_status) == $st ? 'selected' : '' }}>
        {{ __($st) }}
    </option>
@endforeach

            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">{{ __('Active') }}</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ old('is_active', $supplier->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>{{ __('Active') }}</option>
                <option value="0" {{ old('is_active', $supplier->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
            </select>
        </div>

        @php [$lat,$lng] = array_pad(explode(',', $supplier->map_location ?? ''), 2, null); @endphp
        <div class="col-12">
            <x-dashboard::map-picker name="map_location" :label="__('Map Location')" :initialLat="$lat" :initialLng="$lng" />
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('dashboard.suppliers.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
        </div>
    </div>
        </form>
    </div>
</div>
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

    

   // مثال على تعديل rule
$.validator.addMethod("saudiMobile", function(value, element) {
    return this.optional(element) || /^5[0-9]{8}$/.test(value); 
}, "رقم الجوال يجب أن يكون رقم سعودي صحيح (5XXXXXXXX)");

    $.validator.addMethod('saudiCR', function(value){
        if(!value) return true;
        return /^[0-9]{10}$/.test(value);
    }, '{{ __('Commercial Registration Number must be 10 digits') }}');
    $.validator.addMethod('saudiVAT', function(value){
        if(!value) return true;
        return /^3[0-9]{14}$/.test(value);
    }, '{{ __('VAT Number must be 15 digits starting with 3') }}');
    $.validator.addMethod('baladiyaLicense', function(value){
        if(!value) return true;
        return /^[0-9]{8,12}$/.test(value);
    }, '{{ __('Municipality license number must be 8–12 digits') }}');
    $.validator.addMethod('accountNumber', function(value){
        if(!value) return true;
        return /^[0-9]{8,20}$/.test(value);
    }, '{{ __('Account number must be 8–20 digits') }}');
    $.validator.addMethod('saudiIBAN', function(value){
        if(!value) return true;
        return /^SA[0-9]{22}$/.test(value);
    }, '{{ __('IBAN must start with SA and be 24 characters') }}');
    $.validator.addMethod('afterField', function(value, element, selector){
        const other = $(selector).val();
        if(!value || !other) return true;
        return new Date(value) > new Date(other);
    }, '{{ __('Date must be after previous date') }}');

    const $form = $('#supplier_form');
    const validator = $form.data('validator') || $form.validate({
        ignore: [],
        focusInvalid: false,
        errorElement: 'div',
        errorClass: 'invalid-feedback d-block',
        highlight: function(el){
            $(el).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(el){
            $(el).removeClass('is-invalid').addClass('is-valid');
        },
        errorPlacement: function(error, element){
            var name = element.attr('name');
            var $named = $form.find('[data-error-for="'+name+'"]').first();
            if($named.length){ $named.html(error); return; }
            var $container = element.closest('.col-md-6, .col-md-4, .col-12, .form-group').find('.invalid-feedback').first();
            if($container.length){ $container.html(error); } else { error.insertAfter(element); }
        }
    });
    $form.on('submit', function(e){
        if(!$form.valid()){
            e.preventDefault();
            e.stopPropagation();
        }
    });
    $('input[name="phone"]').rules('add', { saudiMobile: true });
    $('input[name="commercial_registration_number"]').rules('add', { saudiCR: true });
    $('input[name="tax_number"]').rules('add', { saudiVAT: true });
    $('input[name="municipality_license_number"]').rules('add', { baladiyaLicense: true });
    $('input[name="account_number"]').rules('add', { accountNumber: true });
    $('input[name="iban"]').rules('add', { saudiIBAN: true });
    $('#municipality_expiry_date').rules('add', { afterField: '#municipality_issue_date' });
    $('input[name="commercial_expiry_date"]').attr('id', 'commercial_expiry_date');
    $('input[name="commercial_issue_date"]').attr('id', 'commercial_issue_date');
    $('#commercial_expiry_date').rules('add', { afterField: '#commercial_issue_date' });
});
</script>
@endpush
@endsection
