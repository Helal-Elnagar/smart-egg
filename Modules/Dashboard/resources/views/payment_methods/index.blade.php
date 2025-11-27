@extends('dashboard::layouts.master')

@section('title', __('Payment Methods') . ' - ' . __('Payment Methods'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.payment_methods.index') }}">{{ __('Payment Methods') }}</a></li>
    <li class="breadcrumb-item active">{{ __('Payment Methods') }}</li>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.payment_methods.index') }}"
    prefix="payment_methods"
    title="{{ __('Payment Methods') }}"
    icon="bi-credit-card"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search by name...')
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
    :showBulkDelete="false"
>
    @include('dashboard::payment_methods.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
