@extends('dashboard::layouts.master')

@section('title', __('Banks') . ' - ' . __('Edit'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.banks.index') }}">{{ __('Banks') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ __('Edit Bank') }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('dashboard.banks.update', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">{{ __('Image') }}</label>
                @if($item->image_url)
                    <div class="mb-2">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" style="height:40px;">
                    </div>
                @endif
                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="is_active" name="is_active" {{ $item->is_active ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">{{ __('Active') }}</label>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
        </form>
    </div>
 </div>
@endsection
