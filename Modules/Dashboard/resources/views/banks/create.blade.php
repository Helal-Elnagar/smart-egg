@extends('dashboard::layouts.master')

@section('title', __('Banks') . ' - ' . __('Create'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.banks.index') }}">{{ __('Banks') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Create') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ __('Create Bank') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.banks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="account_number" class="form-label">{{ __('Account Number') }}</label>
                <input type="text" class="form-control @error('account_number') is-invalid @enderror" id="account_number" name="account_number" value="{{ old('account_number') }}">
                @error('account_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="iban" class="form-label">{{ __('IBAN') }}</label>
                <input type="text" class="form-control @error('iban') is-invalid @enderror" id="iban" name="iban" value="{{ old('iban') }}">
                @error('iban')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="branch_address" class="form-label">{{ __('Branch Address') }}</label>
                <input type="text" class="form-control @error('branch_address') is-invalid @enderror" id="branch_address" name="branch_address" value="{{ old('branch_address') }}">
                @error('branch_address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">{{ __('Image') }}</label>
                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" checked>
                <label class="form-check-label" for="is_active">{{ __('Active') }}</label>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
        </form>
    </div>
 </div>
@endsection

