@extends('dashboard::layouts.master')

@section('title', __('Suppliers List'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.suppliers.index') }}" class="text-decoration-none">{{ __('Suppliers') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.suppliers.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.suppliers.index') }}"
    prefix="suppliers"
    title="{{ __('Suppliers List') }}"
    icon="bi-briefcase"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'review_status' => [
            'type' => 'select',
            'label' => __('Review Status'),
            'options' => [
                '' => __('All'),
                'pending' => __('Pending'),
                'approved' => __('Approved'),
                'rejected' => __('Rejected')
            ]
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
    @include('supplier::admin.suppliers.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
