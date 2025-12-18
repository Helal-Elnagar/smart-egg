@extends('dashboard::layouts.master')

@section('title', __('Orders') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('order.orders.index') }}">{{ __('Orders') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('content')
@php
    $statusOptions = [
        '' => __('All Statuses'),
    ];
    foreach (\Modules\Order\Enums\OrderStatus::cases() as $status) {
        $statusOptions[$status->value] = $status->label();
    }

    $dataRoute = match (true) {
        request()->routeIs('order.orders.cancel_requests') => route('order.orders.cancel_requests'),
        request()->routeIs('order.orders.reported_problems') => route('order.orders.reported_problems'),
        default => route('order.orders.index'),
    };
@endphp

<x-dashboard::data-table
    route="{{ $dataRoute }}"
    prefix="orders"
    title="{{ __('Orders') }}"
    icon="bi-folder"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'status' => [
            'type' => 'select',
            'label' => __('Order Status'),
            'options' => $statusOptions
        ]
    ]"
>
    @include('order::orders.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
