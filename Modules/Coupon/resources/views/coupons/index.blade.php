@extends('dashboard::layouts.master')

@section('title', __('Coupons') . ' - ' . __('List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('coupon.coupons.index') }}">{{ __('Coupons') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('coupon.coupons.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('coupon.coupons.index') }}"
    prefix="coupons"
    title="{{ __('Coupons') }}"
    icon="bi-folder"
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
    @include('coupon::coupons.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

