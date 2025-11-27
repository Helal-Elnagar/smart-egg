@extends('dashboard::layouts.master')

@section('title', __('Delivery') . ' - ' . __('Delivery List'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('delivery.deliveries.index') }}" class="text-decoration-none">{{ __('Delivery') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('Delivery List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('delivery.deliveries.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add Delivery') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('delivery.deliveries.index') }}"
    prefix="deliveries"
    title="{{ __('Delivery List') }}"
    icon="bi-truck"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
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
    @include('delivery::deliveries.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

