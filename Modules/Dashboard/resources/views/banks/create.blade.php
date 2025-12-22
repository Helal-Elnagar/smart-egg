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
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">{{ __('Image') }}</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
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

