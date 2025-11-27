@extends('dashboard::layouts.master')
@section('title', __('View Region'))
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.regions.index') }}">{{ __('Regions') }}</a></li>
    <li class="breadcrumb-item active">{{ __('View') }}</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('View Region') }} #{{ $item->id }}</h5>
        <a href="{{ route('dashboard.regions.index') }}" class="btn btn-outline-secondary">{{ __('Back to List') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <tr>
                    <th style="width:180px">{{ __('Region Name') }}</th>
                    <td>{{ $item->name }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection