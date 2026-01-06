@extends('dashboard::layouts.master')

@section('title', __('Organizations'))

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ __('Organizations') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.organizations.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
   
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.organizations.index') }}"
    prefix="organizations"
    title="{{ __('Organizations List') }}"
    icon="bi-building"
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
                'government' => __('Government'),
                'institution' => __('Institution'),
                'factory' => __('Factory'),
                'company' => __('Company'),
                'hospital' => __('Hospital'),
            ]
        ],
        'account_status' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                'pending' => __('Pending Review'),
                {{-- 'reviewed' => __('Reviewed'), --}}
                'approved' => __('Approved'),
                'rejected' => __('Rejected'),
            ]
        ],
    ]"
>
    @include('organiztion::organizations.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
