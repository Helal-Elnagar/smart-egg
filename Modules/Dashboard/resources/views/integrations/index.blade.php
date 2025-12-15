@extends('dashboard::layouts.master')

@section('title', __('Integrations'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.settings') }}">{{ __('Settings') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Integrations') }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card mb-3">
        <div class="card-body p-0">
            <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#paymob" type="button" role="tab">
                        <i class="bi bi-credit-card me-2"></i>
                        {{ __('Paymob') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#myfatoorah" type="button" role="tab">
                        <i class="bi bi-wallet2 me-2"></i>
                        MyFatoorah
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="paymob" role="tabpanel">
            <form action="{{ route('dashboard.integrations.update') }}" method="POST" class="card">
                @csrf
                @method('PUT')
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>{{ __('Paymob Configuration') }}</h5>
                </div>
                <div class="card-body">
                    <input type="hidden" name="driver" value="paymob">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Test Mode') }}</label>
                            <select name="test_mode" class="form-select">
                                <option value="0" {{ ($paymob && ! $paymob->test_mode) ? 'selected' : '' }}>{{ __('Disabled') }}</option>
                                <option value="1" {{ ($paymob && $paymob->test_mode) ? 'selected' : '' }}>{{ __('Enabled') }}</option>
                            </select>
                            <small class="text-muted">{{ __('When enabled, base URL switches to Paymob sandbox.') }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Base URL') }}</label>
                            <input type="text" name="base_url" class="form-control" value="{{ $paymob->base_url ?? config('gateways.drivers.paymob.base_url') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('API Key') }}</label>
                            <input type="text" name="api_key" class="form-control" value="{{ $paymob->api_key ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Integration ID') }}</label>
                            <input type="number" name="integration_id" class="form-control" value="{{ $paymob->integration_id ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Iframe ID') }}</label>
                            <input type="text" name="iframe_id" class="form-control" value="{{ $paymob->iframe_id ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('HMAC Secret') }}</label>
                            <input type="text" name="hmac_secret" class="form-control" value="{{ $paymob->hmac_secret ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Gateway</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_default" value="0">
                                <input class="form-check-input" type="checkbox" id="pm_is_default" name="is_default" value="1" {{ ($paymob && ($paymob->is_default ?? false)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="pm_is_default">Use Paymob as default</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
        <div class="tab-pane fade" id="myfatoorah" role="tabpanel">
            <form action="{{ route('dashboard.integrations.update') }}" method="POST" class="card">
                @csrf
                @method('PUT')
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-wallet2 me-2"></i>MyFatoorah Configuration</h5>
                </div>
                <div class="card-body">
                    <input type="hidden" name="driver" value="myfatoorah">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('API Key') }}</label>
                            <input type="text" name="api_key" class="form-control" value="{{ $myfatoorah->api_key ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Test Mode') }}</label>
                            <select name="test_mode" class="form-select">
                                <option value="0" {{ ($myfatoorah && ! $myfatoorah->test_mode) ? 'selected' : '' }}>{{ __('Disabled') }}</option>
                                <option value="1" {{ ($myfatoorah && $myfatoorah->test_mode) ? 'selected' : '' }}>{{ __('Enabled') }}</option>
                            </select>
                            <small class="text-muted">applies base URL: apitest.myfatoorah.com (test) vs api-sa.myfatoorah.com (live)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Gateway</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_default" value="0">
                                <input class="form-check-input" type="checkbox" id="myf_is_default" name="is_default" value="1" {{ ($myfatoorah && ($myfatoorah->is_default ?? false)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="myf_is_default">Use MyFatoorah as default</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
