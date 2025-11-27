@extends('dashboard::layouts.master')

@section('title', __('Regions') . ' - ' . __('Regions List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.regions.index') }}">{{ __('Regions') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Regions List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.regions.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.regions.index') }}"
    prefix="regions"
    title="{{ __('Regions List') }}"
    icon="bi-map"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ]
    ]"
>
    @include('dashboard::regions.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
