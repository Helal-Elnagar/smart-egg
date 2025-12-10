@extends('dashboard::layouts.master')

@section('title', __('Stores'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Stores') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.stores.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.stores.index') }}"
    prefix="stores"
    title="{{ __('Stores List') }}"
    icon="bi-shop"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search by name or mobile or email')
        ],
        'account_type' => [
            'type' => 'select',
            'label' => __('Account Type'),
            'options' => [
                '' => __('All'),
                'grocery' => __('Grocery'),
                'poultry_shop' => __('Poultry Shop'),
                'supermarket' => __('Supermarket'),
            ]
        ],
        'account_status' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                'pending' => __('Pending Review'),
                'reviewed' => __('Reviewed'),
                'approved' => __('Approved'),
                'rejected' => __('Rejected'),
            ]
        ],
    ]"
>
    @include('stores::stores.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
