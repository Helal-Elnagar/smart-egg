@extends('dashboard::layouts.master')

@section('title', 'تعديل دولة')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.countries.index') }}">الدول</a></li>
    <li class="breadcrumb-item active">تعديل</li>
@endsection

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">تعديل دولة #{{ $item->id }}</h5>
            <a href="{{ route('dashboard.countries.index') }}" class="btn btn-outline-secondary">عودة للقائمة</a>
        </div>
        <div class="card-body">
            <form class="needs-validation" novalidate action="{{ route('dashboard.countries.update', $item->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name', $item->name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Key</label>
                        <input type="text" name="key" class="form-control" placeholder="Key" value="{{ old('key', $item->key) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Currency</label>
                        <input type="text" name="currency" class="form-control" placeholder="Currency" value="{{ old('currency', $item->currency) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Currency code</label>
                        <input type="text" name="currency_code" class="form-control" placeholder="Currency code" value="{{ old('currency_code', $item->currency_code) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Iso2</label>
                        <input type="text" name="iso2" class="form-control" placeholder="Iso2" value="{{ old('iso2', $item->iso2) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Iso3</label>
                        <input type="text" name="iso3" class="form-control" placeholder="Iso3" value="{{ old('iso3', $item->iso3) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Flag</label>
                        <input type="text" name="flag" class="form-control" placeholder="Flag" value="{{ old('flag', $item->flag) }}">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check-circle me-1"></i> تحديث</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
