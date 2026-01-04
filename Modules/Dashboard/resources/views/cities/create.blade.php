@extends('dashboard::layouts.master')
@section('title', __('Add City'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.cities.index') }}">{{ __('Cities') }}</a></li>
    <li class="breadcrumb-item active">

                {{ __('Create') }}

    </li>
@endsection
@section('content')
<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">  {{ __('Add City') }}</h5>

    <a href="{{ route('dashboard.cities.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
  </div>
  <div class="card-body">
    <form class="needs-validation" novalidate action="{{ route('dashboard.cities.store') }}" method="POST">
      @csrf
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">{{ __('Name') }}</label>
          <input type="text" name="name" class="form-control" placeholder="{{ __('Name') }}" value="{{ old('name') }}">
          @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">
                    {{ __('Country') }}

          </label>
          <select name="country_id" id="city-country" class="form-select">
            <option value="">
                        {{ __('Select Country') }}

            </option>
            @foreach($countries as $c)
              <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
          </select>
          @error('country_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">{{ __('Region') }}

          </label>
          <select name="region_id" id="city-region" class="form-select" {{ old('country_id') ? '' : 'disabled' }}>
            <option value="" >{{ __('Select Region') }}

            </option>
            @if(old('country_id') && isset($regions))
              @foreach($regions as $r)
                <option value="{{ $r->id }}" {{ old('region_id') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
              @endforeach
            @endif
          </select>
          @error('region_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-12">
          <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> {{ __('Save') }}</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function(){
    const $country = document.getElementById('city-country');
    const $region = document.getElementById('city-region');
    const regionsRoute = @json(route('dashboard.cities.regions'));

    async function loadRegions(countryId){
      $region.innerHTML = '<option value="">اختر المنطقة</option>';
      if(!countryId){ $region.disabled = true; return; }
      try{
        const res = await fetch(`${regionsRoute}?country_id=${countryId}`);
        const data = await res.json();
        (data.regions || []).forEach(r => {
          const opt = document.createElement('option');
          opt.value = r.id; opt.textContent = r.name;
          $region.appendChild(opt);
        });
        $region.disabled = false;
      }catch(e){ console.error('Failed to load regions', e); }
    }

    $country?.addEventListener('change', (ev) => {
      const val = ev.target.value;
      $region.value = '';
      loadRegions(val);
    });
  })();
</script>
@endpush
