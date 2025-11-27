@extends('dashboard::layouts.master')

@section('title', __('Banners') . ' - ' . __('Banners'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.banners.index') }}">{{ __('Banners') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Banners') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.banners.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.banners.index') }}"
    deleteRoute="{{ route('dashboard.banners.bulkDestroy') }}"
    prefix="banners"
    title="{{ __('Banners') }}"
    icon="bi-image"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search by link...')
        ],
        'is_active' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                '1' => __('Active'),
                '0' => __('Inactive')
            ]
        ]
    ]"
>
    @include('content::banners.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
